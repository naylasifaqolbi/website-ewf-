<?php

namespace App\Console\Commands;

use App\Models\Application;
use App\Models\ApplicationGeneratedDocument;
use App\Models\ApplicationStatusHistory;
use App\Services\InternshipDocumentService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class IssueInternshipCertificates extends Command
{
    protected $signature = 'internship:issue-certificates';

    protected $description = 'Menerbitkan sertifikat magang otomatis pada H-1 dan menyelesaikan status pada hari H';

    public function handle(
        InternshipDocumentService $documentService
    ): int {

        /*
        |--------------------------------------------------------------------------
        | 1. PENERBITAN SERTIFIKAT PADA H-1
        |--------------------------------------------------------------------------
        */

        $tomorrow = today()->addDay();

$applications = Application::with('internshipDetail')
    ->where('application_type', 'internship')
    ->where('status', 'accepted')
    ->whereHas('internshipDetail', function ($query) use ($tomorrow) {
        $query->whereDate('end_date', '<=', $tomorrow);
    })
    ->get();

        foreach ($applications as $application) {
            try {
                $documentService->issueCertificate($application, true);

                $this->info(
                    "Sertifikat berhasil diterbitkan: {$application->full_name}"
                );

            } catch (\Throwable $e) {
                report($e);

                $this->error(
                    "Gagal menerbitkan sertifikat: {$application->full_name}"
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | 2. PERUBAHAN STATUS MENJADI COMPLETED PADA HARI H
        |--------------------------------------------------------------------------
        */

        $completedApplications = Application::where('application_type', 'internship')
            ->where('status', 'accepted')
            ->whereHas('internshipDetail', function ($query) {
                $query->whereDate('end_date', '<=', today());
            })
            ->whereHas('generatedDocuments', function ($query) {
                $query->where(
                    'document_type',
                    'completion_certificate'
                );
            })
            ->get();

        foreach ($completedApplications as $application) {
            try {
                DB::transaction(function () use ($application) {

                    $lockedApplication = Application::lockForUpdate()
                        ->findOrFail($application->id);

                    // Pastikan status masih accepted.
                    if ($lockedApplication->status !== 'accepted') {
                        return;
                    }

                    $oldStatus = $lockedApplication->status;

                    $lockedApplication->update([
                        'status' => 'completed',
                    ]);

                    ApplicationStatusHistory::create([
                        'application_id' => $lockedApplication->id,
                        'changed_by' => null,
                        'old_status' => $oldStatus,
                        'new_status' => 'completed',
                        'note' => 'Status magang diperbarui otomatis oleh sistem pada tanggal selesai magang.',
                    ]);
                });

                $this->info(
                    "Status magang berhasil diselesaikan: {$application->full_name}"
                );

            } catch (\Throwable $e) {
                report($e);

                $this->error(
                    "Gagal memperbarui status: {$application->full_name}"
                );
            }
        }

        $this->info('Proses otomatisasi sertifikat magang selesai.');

        return self::SUCCESS;
    }
}
