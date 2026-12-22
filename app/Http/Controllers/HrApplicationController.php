<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\ApplicationDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Services\InternshipDocumentService;

class HrApplicationController extends Controller
{
    /**
     * Daftar seluruh pengajuan.
     */
    public function index(Request $request): View
    {
        $query = Application::query()
            ->with([
                'user',
                'internshipDetail',
                'jobDetail',
            ]);

        // Filter jenis pengajuan.
        if ($request->filled('type')) {
            $query->where('application_type', $request->type);
        }

        // Filter status.
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Pencarian nama atau email.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $applications = $query
            ->orderByDesc('submitted_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('hr.applications.index', compact('applications'));
    }

    /**
     * Detail pengajuan.
     */
    public function show(Application $application): View
    {
        $application->load([
            'user',
            'internshipDetail',
            'jobDetail',
            'documents.verifier',
            'statusHistories.changedBy',
            'generatedDocuments.issuer'
        ]);

        return view('hr.applications.show', compact('application'));
    }

    /**
     * Verifikasi dokumen.
     */
    public function verifyDocument(
        Request $request,
        ApplicationDocument $document
    ): RedirectResponse {
        $validated = $request->validate([
            'is_verified' => 'required|boolean',
            'verification_note' => 'nullable|string|max:2000',
        ]);

        // Pastikan dokumen memang terkait dengan pengajuan.
        $application = $document->application;

        $document->update([
            'is_verified' => $validated['is_verified'],
            'verification_note' => $validated['verification_note'] ?? null,
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        return redirect()
            ->route('hr.applications.show', $application->id)
            ->with('success', 'Verifikasi dokumen berhasil diperbarui.');
    }

    /**
     * Mengunduh dokumen secara aman.
     */
    public function downloadDocument(
        ApplicationDocument $document
    ): StreamedResponse|RedirectResponse {
        if (!Storage::disk('public')->exists($document->file_path)) {
            return back()->with(
                'error',
                'File dokumen tidak ditemukan.'
            );
        }

        return Storage::disk('public')->download(
            $document->file_path,
            $document->original_name
        );
    }

    
    /**
     * Memperbarui status pengajuan.
     */
    public function updateStatus(
        Request $request,
        Application $application,
        InternshipDocumentService $documentService
    ): RedirectResponse {
        $validated = $request->validate([
            'status' => [
                'required',
                'in:pending,in_selection,accepted,rejected,completed',
            ],
            'note' => 'nullable|string|max:2000',
        ]);

        $connection = DB::connection($application->getConnectionName());

        $connection->transaction(function () use (
            $application,
            $validated,
            $connection
        ) {
            $lockedApplication = $application->newQuery()
                ->whereKey($application->id)
                ->lockForUpdate()
                ->firstOrFail();

            $oldStatus = $lockedApplication->status;
            $newStatus = $validated['status'];

            if ($oldStatus === $newStatus) {
                return;
            }

            try {
                $connection->statement(
                    'SET @ewf_hr_status_change = 1'
                );

                $connection->statement(
                    'SET @ewf_hr_changed_by = ?',
                    [Auth::id()]
                );

                $connection->statement(
                    'SET @ewf_hr_status_note = ?',
                    [$validated['note'] ?? null]
                );

                $lockedApplication->update([
                    'status' => $newStatus,
                ]);
            } finally {
                $connection->statement(
                    'SET @ewf_hr_status_change = NULL'
                );

                $connection->statement(
                    'SET @ewf_hr_changed_by = NULL'
                );

                $connection->statement(
                    'SET @ewf_hr_status_note = NULL'
                );
            }
        });

        // Otomatis menerbitkan LOA ketika pengajuan magang diterima.
        $application->refresh();

        if (
            $application->application_type === 'internship' &&
            $application->status === 'accepted'
        ) {
            try {
                $documentService->issueLoa($application);
            } catch (\Throwable $e) {
                report($e);

                return redirect()
                    ->route('hr.applications.show', $application->id)
                    ->with(
                        'error',
                        'Status berhasil diperbarui, tetapi LOA gagal dibuat. Periksa data magang dan konfigurasi PDF.'
                    );
            }
        }

        return redirect()
            ->route('hr.applications.show', $application->id)
            ->with('success', 'Status pengajuan berhasil diperbarui.');
    }
}