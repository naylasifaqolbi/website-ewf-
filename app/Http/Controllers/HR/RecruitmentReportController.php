<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RecruitmentReportController extends Controller
{
    private function filteredQuery(Request $request)
    {
        $query = Application::query();

        if ($request->filled('start_date')) {
            $query->whereDate('submitted_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('submitted_at', '<=', $request->end_date);
        }

        if ($request->filled('type')) {
            $query->where('application_type', $request->type);
        }

        return $query;
    }

    public function index(Request $request): View
    {
        $query = $this->filteredQuery($request);

        // Statistik pengajuan berdasarkan database.
        $summary = [
            'total' => (clone $query)->count(),

            'job' => (clone $query)
                ->where('application_type', 'job')
                ->count(),

            'internship' => (clone $query)
                ->where('application_type', 'internship')
                ->count(),

            'pending' => (clone $query)
                ->where('status', 'pending')
                ->count(),

            'in_selection' => (clone $query)
                ->where('status', 'in_selection')
                ->count(),

            'accepted' => (clone $query)
                ->where('status', 'accepted')
                ->count(),

            'rejected' => (clone $query)
                ->where('status', 'rejected')
                ->count(),

            'completed' => (clone $query)
                ->where('status', 'completed')
                ->count(),
        ];

        // Data khusus untuk chart hasil seleksi.
        $selectionChart = [
            'labels' => [
                'Dalam Seleksi',
                'Diterima',
                'Tidak Diterima',
                'Selesai',
            ],

            'data' => [
                $summary['in_selection'],
                $summary['accepted'],
                $summary['rejected'],
                $summary['completed'],
            ],
        ];

        // Rincian pengajuan.
        $applications = (clone $query)
            ->with(['internshipDetail', 'jobDetail'])
            ->latest('submitted_at')
            ->paginate(15)
            ->withQueryString();

        // Rekapitulasi pengajuan per bulan.
        $monthly = (clone $query)
            ->selectRaw('YEAR(submitted_at) as year, MONTH(submitted_at) as month, COUNT(*) as total')
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        return view(
            'hr.reports.index',
            compact(
                'summary',
                'selectionChart',
                'applications',
                'monthly'
            )
        );
    }

    public function export(Request $request): StreamedResponse
    {
        $applications = $this->filteredQuery($request)
            ->with(['internshipDetail', 'jobDetail'])
            ->orderBy('submitted_at')
            ->get();

        $filename = 'laporan-rekrutmen-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($applications) {
            $handle = fopen('php://output', 'w');

            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'ID Pengajuan',
                'Tanggal Pengajuan',
                'Nama Pelamar',
                'Email',
                'Telepon',
                'Jenis Pengajuan',
                'Kategori Magang',
                'Posisi',
                'Status',
            ], ';');

            foreach ($applications as $application) {
                $category = $application->internshipDetail?->category;

                $categoryLabel = match ($category) {
                    'school' => 'Magang SMA/SMK',
                    'college' => 'Magang Mahasiswa',
                    default => '-',
                };

                fputcsv($handle, [
                    $application->id,
                    optional($application->submitted_at)->format('Y-m-d H:i:s'),
                    $application->full_name,
                    $application->email,
                    $application->phone,
                    $application->application_type === 'job'
                        ? 'Lamaran Kerja'
                        : 'Magang',
                    $categoryLabel,
                    $application->jobDetail?->position ?? '-',
                    $application->status,
                ], ';');
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
