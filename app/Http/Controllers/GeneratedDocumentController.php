<?php

namespace App\Http\Controllers;

use App\Models\ApplicationGeneratedDocument;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GeneratedDocumentController extends Controller
{
    /**
     * Unduhan dokumen oleh HR.
     */
    public function downloadForHr(
        ApplicationGeneratedDocument $document
    ): StreamedResponse {
        abort_unless(
            Auth::user()?->role === 'hr',
            403
        );

        return $this->download($document);
    }

    /**
     * Unduhan dokumen oleh pemilik pengajuan.
     */
    public function downloadForApplicant(
        ApplicationGeneratedDocument $document
    ): StreamedResponse {
        abort_unless(
            $document->application->user_id === Auth::id(),
            403
        );

        return $this->download($document);
    }

    private function download(
        ApplicationGeneratedDocument $document
    ): StreamedResponse {
        abort_unless(
            Storage::disk('local')->exists($document->file_path),
            404,
            'File dokumen tidak ditemukan.'
        );

        $filename = $document->document_type === 'loa'
            ? 'Surat-Keterangan-Magang.pdf'
            : 'Sertifikat-Penyelesaian-Magang.pdf';

        return Storage::disk('local')->download(
            $document->file_path,
            $filename
        );
    }
}
