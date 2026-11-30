<?php

namespace App\Services;

use App\Models\Application;
use App\Models\ApplicationGeneratedDocument;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class InternshipDocumentService
{
    /**
     * Menerbitkan Surat Keterangan Magang / LOA.
     */
    public function issueLoa(Application $application): ApplicationGeneratedDocument
    {
        if ($application->application_type !== 'internship') {
            throw ValidationException::withMessages([
                'document' => 'Dokumen ini hanya untuk pengajuan magang.',
            ]);
        }

        if ($application->status !== 'accepted') {
            throw ValidationException::withMessages([
                'document' => 'LOA hanya dapat diterbitkan untuk pengajuan yang diterima.',
            ]);
        }

        return $this->generate($application, 'loa');
    }

    /**
     * Menerbitkan sertifikat penyelesaian magang.
     */
    public function issueCertificate(
        Application $application,
        bool $automatic = false
    ): ApplicationGeneratedDocument {
        if ($application->application_type !== 'internship') {
            throw ValidationException::withMessages([
                'document' => 'Sertifikat hanya untuk pengajuan magang.',
            ]);
        }

        $detail = $application->internshipDetail;

        if (!$detail || !$detail->end_date) {
            throw ValidationException::withMessages([
                'document' => 'Tanggal selesai magang belum tersedia.',
            ]);
        }

        // Sertifikat dapat diterbitkan mulai H-1 tanggal selesai magang.
        if ($detail->end_date->gt(today()->addDay())) {
            throw ValidationException::withMessages([
                'document' => 'Sertifikat hanya dapat diterbitkan mulai H-1 tanggal selesai magang.',
            ]);
        }

        if (!in_array($application->status, ['accepted', 'completed'])) {
            throw ValidationException::withMessages([
                'document' => 'Pengajuan belum memenuhi syarat penerbitan sertifikat.',
            ]);
        }

        $document = $this->generate(
            $application,
            'completion_certificate'
        );

        return $document;
    }

    /**
     * Membuat PDF dan menyimpan dokumen.
     */
    private function generate(
        Application $application,
        string $documentType
    ): ApplicationGeneratedDocument {
        return DB::transaction(function () use ($application, $documentType) {

            $lockedApplication = Application::with('internshipDetail')
                ->lockForUpdate()
                ->findOrFail($application->id);

            $detail = $lockedApplication->internshipDetail;

            if (!$detail) {
                throw ValidationException::withMessages([
                    'document' => 'Detail magang tidak ditemukan.',
                ]);
            }

            // Memeriksa apakah dokumen sudah pernah diterbitkan.
            $existing = ApplicationGeneratedDocument::where(
                'application_id',
                $lockedApplication->id
            )
                ->where('document_type', $documentType)
                ->first();

            $now = now();

            // Jika sudah ada, pertahankan nomor dan tanggal penerbitan.
            // Jika belum ada, buat nomor dan tanggal baru.
            $number = $existing?->document_number
                ?? (
                    'EWF/' .
                    strtoupper($documentType) . '/' .
                    $now->format('Ymd') . '/' .
                    Str::upper(Str::random(5))
                );

            $issuedAt = $existing?->issued_at ?? $now;

            $snapshot = [
                'full_name' => $lockedApplication->full_name,
                'email' => $lockedApplication->email,
                'phone' => $lockedApplication->phone,
                'application_id' => $lockedApplication->id,

                'category' => $detail->category,
                'school_name' => $detail->school_name,
                'school_major' => $detail->school_major,
                'school_identification_number' =>
                    $detail->school_identification_number,

                'university_name' => $detail->university_name,
                'faculty' => $detail->faculty,
                'study_program' => $detail->study_program,
                'student_identification_number' =>
                    $detail->student_identification_number,

                'internship_field' => $detail->internship_field,
                'start_date' => $detail->start_date?->format('Y-m-d'),
                'end_date' => $detail->end_date?->format('Y-m-d'),

                'document_number' => $number,
                'issued_at' => $issuedAt->format('Y-m-d'),
            ];

            $view = $documentType === 'loa'
                ? 'pdf.internship-loa'
                : 'pdf.internship-certificate';

            $pdf = Pdf::loadView($view, [
                'data' => $snapshot,
            ])->setPaper(
                'a4',
                $documentType === 'loa' ? 'portrait' : 'landscape'
            );

            $folder = 'generated-documents/' .
                $lockedApplication->id;

            $fileName = $documentType . '-' .
                $lockedApplication->id . '.pdf';

            // Gunakan path lama jika dokumen sudah tersedia.
            $path = $existing?->file_path
                ?? ($folder . '/' . $fileName);

            // Menyimpan PDF terbaru.
            Storage::disk('local')->put(
                $path,
                $pdf->output()
            );

            if ($existing) {
                // Memperbarui informasi dokumen yang sudah ada.
                $existing->update([
                    'data_snapshot' => $snapshot,
                ]);

                return $existing->fresh();
            }

            try {
                return ApplicationGeneratedDocument::create([
                    'application_id' => $lockedApplication->id,
                    'document_type' => $documentType,
                    'document_number' => $number,
                    'file_path' => $path,
                    'data_snapshot' => $snapshot,
                    'issued_at' => $issuedAt,
                    'issued_by' => Auth::id(),
                ]);
            } catch (\Throwable $e) {
                Storage::disk('local')->delete($path);

                throw $e;
            }
        });
    }
}
