<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\JobVacancy;
use App\Models\ExecutiveMonthlySummary;
use App\Exports\ExecutiveDashboardExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class ExecutiveDashboardController extends Controller
{
    public function index(Request $request): View
    {
        // 1. Validasi filter periode dan simulasi
        $validated = $request->validate([
            'period' => 'nullable|in:all,month,3months,6months,year,custom',
            'date_from' => 'nullable|required_if:period,custom|date_format:Y-m-d',
            'date_to' => 'nullable|required_if:period,custom|date_format:Y-m-d|after_or_equal:date_from',
            'growth_rate' => 'nullable|numeric|min:0|max:500',
            'target_acceptance_rate' => 'nullable|numeric|min:0|max:100',
        ]);

        $period = $validated['period'] ?? 'all';

        // 2. Menentukan rentang periode
        $startDate = null;
        $endDate = null;

        switch ($period) {
            case 'month':
                $startDate = now()->startOfMonth();
                $endDate = now()->endOfDay();
                break;

            case '3months':
                $startDate = now()->subMonths(2)->startOfMonth();
                $endDate = now()->endOfDay();
                break;

            case '6months':
                $startDate = now()->subMonths(5)->startOfMonth();
                $endDate = now()->endOfDay();
                break;

            case 'year':
                $startDate = now()->startOfYear();
                $endDate = now()->endOfDay();
                break;

            case 'custom':
                $startDate = Carbon::parse($validated['date_from'])->startOfDay();
                $endDate = Carbon::parse($validated['date_to'])->endOfDay();
                break;
        }

        // 3. Mengambil hasil ETL dari tabel ringkasan bulanan
        $summaryQuery = ExecutiveMonthlySummary::query();

        if ($startDate && $endDate) {
            $startPeriod = ($startDate->year * 100) + $startDate->month;
            $endPeriod = ($endDate->year * 100) + $endDate->month;

            $summaryQuery->whereRaw(
                '(year * 100 + month) BETWEEN ? AND ?',
                [$startPeriod, $endPeriod]
            );
        }

        $summaryRows = $summaryQuery
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        // 4. Menghitung indikator berdasarkan sumber data
        if ($period === 'custom') {

            // Filter tanggal kustom menggunakan tanggal pengajuan sebenarnya
            $applicationQuery = Application::query()
                ->whereBetween('submitted_at', [$startDate, $endDate]);

            $totalApplications = (clone $applicationQuery)->count();

            $internshipApplications = (clone $applicationQuery)
                ->where('application_type', 'internship')
                ->count();

            $jobApplications = (clone $applicationQuery)
                ->where('application_type', 'job')
                ->count();

            $pendingApplications = (clone $applicationQuery)
                ->where('status', 'pending')
                ->count();

            $inSelectionApplications = (clone $applicationQuery)
                ->where('status', 'in_selection')
                ->count();

            $acceptedApplications = (clone $applicationQuery)
                ->where('status', 'accepted')
                ->count();

            $rejectedApplications = (clone $applicationQuery)
                ->where('status', 'rejected')
                ->count();

            $completedApplications = (clone $applicationQuery)
                ->where('status', 'completed')
                ->count();

            // Lowongan dihitung berdasarkan tanggal dibuat
            $vacancyQuery = JobVacancy::query()
                ->whereBetween('created_at', [$startDate, $endDate]);

            $totalVacancies = (clone $vacancyQuery)->count();

            $openVacancies = (clone $vacancyQuery)
                ->where('status', 'open')
                ->count();

            $closedVacancies = (clone $vacancyQuery)
                ->where('status', 'closed')
                ->count();

        } else {

            // Periode biasa menggunakan hasil ETL
            $totalApplications = (int) $summaryRows->sum('total_applications');
            $internshipApplications = (int) $summaryRows->sum('internship_applications');
            $jobApplications = (int) $summaryRows->sum('job_applications');

            $pendingApplications = (int) $summaryRows->sum('pending_applications');
            $inSelectionApplications = (int) $summaryRows->sum('in_selection_applications');
            $acceptedApplications = (int) $summaryRows->sum('accepted_applications');
            $rejectedApplications = (int) $summaryRows->sum('rejected_applications');
            $completedApplications = (int) $summaryRows->sum('completed_applications');

            $totalVacancies = (int) $summaryRows->sum('total_vacancies');
            $openVacancies = (int) $summaryRows->sum('open_vacancies');
            $closedVacancies = (int) $summaryRows->sum('closed_vacancies');
        }

        // 5. Menghitung KPI dalam bentuk persentase
        $acceptanceRate = $totalApplications > 0
            ? round(($acceptedApplications / $totalApplications) * 100, 2)
            : 0;

        $rejectionRate = $totalApplications > 0
            ? round(($rejectedApplications / $totalApplications) * 100, 2)
            : 0;

        $processingApplications = $pendingApplications + $inSelectionApplications;

        $processingRate = $totalApplications > 0
            ? round(($processingApplications / $totalApplications) * 100, 2)
            : 0;

        $completionRate = $totalApplications > 0
            ? round(($completedApplications / $totalApplications) * 100, 2)
            : 0;

        // Waktu terakhir ETL dijalankan
        $lastProcessedAt = ExecutiveMonthlySummary::max('processed_at');

        // 6. WHAT-IF ANALYSIS
        $growthRate = (float) ($validated['growth_rate'] ?? 0);
        $targetAcceptanceRate = (float) ($validated['target_acceptance_rate'] ?? 0);

        $projectedApplications = (int) ceil(
            $totalApplications * (1 + ($growthRate / 100))
        );

        $projectedAccepted = (int) round(
            $projectedApplications * ($targetAcceptanceRate / 100)
        );

        $actualAcceptanceRate = $acceptanceRate;

        $applicationIncrease = $projectedApplications - $totalApplications;
        $acceptedIncrease = $projectedAccepted - $acceptedApplications;

        // 7. Menentukan rentang grafik bulanan
        if ($startDate && $endDate) {
            $trendStart = $startDate->copy()->startOfMonth();
            $trendEnd = $endDate->copy()->startOfMonth();
        } else {
            $firstSummary = $summaryRows->first();

            $trendStart = $firstSummary
                ? Carbon::createFromDate($firstSummary->year, $firstSummary->month, 1)
                : now()->startOfMonth();

            $trendEnd = now()->startOfMonth();
        }

        // 8. Mengambil data grafik sesuai sumber yang digunakan
        if ($period === 'custom') {
            // Grafik tanggal kustom menggunakan data pengajuan sebenarnya
            $trendRows = Application::query()
                ->whereBetween('submitted_at', [$startDate, $endDate])
                ->selectRaw("
                    YEAR(submitted_at) as year,
                    MONTH(submitted_at) as month,
                    SUM(CASE WHEN application_type = 'internship' THEN 1 ELSE 0 END) as internship_applications,
                    SUM(CASE WHEN application_type = 'job' THEN 1 ELSE 0 END) as job_applications
                ")
                ->groupByRaw('YEAR(submitted_at), MONTH(submitted_at)')
                ->get();
        } else {
            // Grafik periode biasa menggunakan hasil ETL
            $trendRows = $summaryRows;
        }

        // 9. Menyusun data grafik bulanan
        $monthlyTrend = [];

        $monthlyPeriod = CarbonPeriod::create(
            $trendStart,
            '1 month',
            $trendEnd
        );

        foreach ($monthlyPeriod as $month) {
            $row = $trendRows->first(function ($item) use ($month) {
                return (int) $item->year === (int) $month->year
                    && (int) $item->month === (int) $month->month;
            });

            $monthlyTrend[] = [
                'month' => $month->format('M Y'),
                'month_number' => (int) $month->month,
                'year' => (int) $month->year,
                'internship' => (int) ($row->internship_applications ?? 0),
                'job' => (int) ($row->job_applications ?? 0),
            ];
        }

        return view('admin.executive-dashboard.index', compact(
            'period',
            'startDate',
            'endDate',
            'totalApplications',
            'internshipApplications',
            'jobApplications',
            'acceptedApplications',
            'rejectedApplications',
            'pendingApplications',
            'inSelectionApplications',
            'completedApplications',
            'totalVacancies',
            'openVacancies',
            'closedVacancies',
            'acceptanceRate',
            'rejectionRate',
            'processingApplications',
            'processingRate',
            'completionRate',
            'lastProcessedAt',
            'monthlyTrend',
            'growthRate',
            'targetAcceptanceRate',
            'projectedApplications',
            'projectedAccepted',
            'actualAcceptanceRate',
            'applicationIncrease',
            'acceptedIncrease'
        ));
    }

    public function applications(Request $request): View
    {
        $validated = $request->validate([
            'type' => 'nullable|in:internship,job',
            'status' => 'nullable|in:pending,in_selection,accepted,rejected,completed',
            'period' => 'nullable|in:all,month,3months,6months,year,custom',
            'date_from' => 'nullable|required_if:period,custom|date_format:Y-m-d',
            'date_to' => 'nullable|required_if:period,custom|date_format:Y-m-d|after_or_equal:date_from',
            'month' => 'nullable|integer|min:1|max:12',
            'year' => 'nullable|integer|min:2000|max:2100',
        ]);

        $period = $validated['period'] ?? 'all';

        $startDate = null;
        $endDate = null;

        switch ($period) {
            case 'month':
                $startDate = now()->startOfMonth();
                $endDate = now()->endOfDay();
                break;

            case '3months':
                $startDate = now()->subMonths(2)->startOfMonth();
                $endDate = now()->endOfDay();
                break;

            case '6months':
                $startDate = now()->subMonths(5)->startOfMonth();
                $endDate = now()->endOfDay();
                break;

            case 'year':
                $startDate = now()->startOfYear();
                $endDate = now()->endOfDay();
                break;

            case 'custom':
                $startDate = Carbon::parse($validated['date_from'])->startOfDay();
                $endDate = Carbon::parse($validated['date_to'])->endOfDay();
                break;
        }

        if (!empty($validated['month']) && !empty($validated['year'])) {
            $startDate = Carbon::createFromDate(
                $validated['year'],
                $validated['month'],
                1
            )->startOfMonth();

            $endDate = $startDate->copy()->endOfMonth();
        }

        $query = Application::query();

        if ($startDate) {
            $query->where('submitted_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('submitted_at', '<=', $endDate);
        }

        if (!empty($validated['month']) && !empty($validated['year'])) {
            $query->whereYear('submitted_at', $validated['year'])
                ->whereMonth('submitted_at', $validated['month']);
        }

        if (!empty($validated['type'])) {
            $query->where('application_type', $validated['type']);
        }

        if (!empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        $applications = $query
            ->latest('submitted_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.executive-dashboard.applications', compact(
            'applications',
            'period',
            'startDate',
            'endDate',
            'validated'
        ));
    }

        public function export(Request $request)
    {
        $validated = $request->validate([
            'period' => 'nullable|in:all,month,3months,6months,year,custom',
            'date_from' => 'nullable|required_if:period,custom|date_format:Y-m-d',
            'date_to' => 'nullable|required_if:period,custom|date_format:Y-m-d|after_or_equal:date_from',
        ]);

        $period = $validated['period'] ?? 'all';

        // Menentukan rentang tanggal
        $startDate = null;
        $endDate = null;

        switch ($period) {
            case 'month':
                $startDate = now()->startOfMonth();
                $endDate = now()->endOfDay();
                break;

            case '3months':
                $startDate = now()->subMonths(2)->startOfMonth();
                $endDate = now()->endOfDay();
                break;

            case '6months':
                $startDate = now()->subMonths(5)->startOfMonth();
                $endDate = now()->endOfDay();
                break;

            case 'year':
                $startDate = now()->startOfYear();
                $endDate = now()->endOfDay();
                break;

            case 'custom':
                $startDate = Carbon::parse($validated['date_from'])->startOfDay();
                $endDate = Carbon::parse($validated['date_to'])->endOfDay();
                break;
        }

        // Mengambil data sesuai periode
        if ($period === 'custom') {
            $applicationQuery = Application::query()
                ->whereBetween('submitted_at', [$startDate, $endDate]);

            $totalApplications = (clone $applicationQuery)->count();

            $internshipApplications = (clone $applicationQuery)
                ->where('application_type', 'internship')->count();

            $jobApplications = (clone $applicationQuery)
                ->where('application_type', 'job')->count();

            $pendingApplications = (clone $applicationQuery)
                ->where('status', 'pending')->count();

            $inSelectionApplications = (clone $applicationQuery)
                ->where('status', 'in_selection')->count();

            $acceptedApplications = (clone $applicationQuery)
                ->where('status', 'accepted')->count();

            $rejectedApplications = (clone $applicationQuery)
                ->where('status', 'rejected')->count();

            $completedApplications = (clone $applicationQuery)
                ->where('status', 'completed')->count();

            $vacancyQuery = JobVacancy::query()
                ->whereBetween('created_at', [$startDate, $endDate]);

            $totalVacancies = (clone $vacancyQuery)->count();

            $openVacancies = (clone $vacancyQuery)
                ->where('status', 'open')->count();

            $closedVacancies = (clone $vacancyQuery)
                ->where('status', 'closed')->count();

        } else {
            $summaryQuery = ExecutiveMonthlySummary::query();

            if ($startDate && $endDate) {
                $startPeriod = ($startDate->year * 100) + $startDate->month;
                $endPeriod = ($endDate->year * 100) + $endDate->month;

                $summaryQuery->whereRaw(
                    '(year * 100 + month) BETWEEN ? AND ?',
                    [$startPeriod, $endPeriod]
                );
            }

            $summaryRows = $summaryQuery->get();

            $totalApplications = (int) $summaryRows->sum('total_applications');
            $internshipApplications = (int) $summaryRows->sum('internship_applications');
            $jobApplications = (int) $summaryRows->sum('job_applications');

            $pendingApplications = (int) $summaryRows->sum('pending_applications');
            $inSelectionApplications = (int) $summaryRows->sum('in_selection_applications');
            $acceptedApplications = (int) $summaryRows->sum('accepted_applications');
            $rejectedApplications = (int) $summaryRows->sum('rejected_applications');
            $completedApplications = (int) $summaryRows->sum('completed_applications');

            $totalVacancies = (int) $summaryRows->sum('total_vacancies');
            $openVacancies = (int) $summaryRows->sum('open_vacancies');
            $closedVacancies = (int) $summaryRows->sum('closed_vacancies');
        }

        // Menghitung persentase
        $acceptanceRate = $totalApplications > 0
            ? round(($acceptedApplications / $totalApplications) * 100, 2)
            : 0;

        $rejectionRate = $totalApplications > 0
            ? round(($rejectedApplications / $totalApplications) * 100, 2)
            : 0;

        $processingRate = $totalApplications > 0
            ? round((($pendingApplications + $inSelectionApplications) / $totalApplications) * 100, 2)
            : 0;

        $completionRate = $totalApplications > 0
            ? round(($completedApplications / $totalApplications) * 100, 2)
            : 0;

        // Menentukan label periode laporan
        $periodLabel = $period === 'custom'
            ? $startDate->format('d-m-Y') . ' sampai ' . $endDate->format('d-m-Y')
            : match ($period) {
                'month' => 'Bulan Ini',
                '3months' => '3 Bulan Terakhir',
                '6months' => '6 Bulan Terakhir',
                'year' => 'Tahun Ini',
                default => 'Semua Periode',
            };

        // Menyusun isi laporan
        $rows = [
            ['Periode Laporan', $periodLabel],
            ['Waktu Ekspor', now()->format('d-m-Y H:i:s')],
            [''],
            ['RINGKASAN PENGAJUAN'],
            ['Total Pengajuan', $totalApplications],
            ['Pengajuan Magang', $internshipApplications],
            ['Lamaran Pekerjaan', $jobApplications],
            [''],
            ['DISTRIBUSI STATUS PENGAJUAN'],
            ['Menunggu', $pendingApplications],
            ['Dalam Seleksi', $inSelectionApplications],
            ['Diterima', $acceptedApplications],
            ['Ditolak', $rejectedApplications],
            ['Selesai', $completedApplications],
            [''],
            ['INDIKATOR KINERJA REKRUTMEN'],
            ['Tingkat Penerimaan (%)', $acceptanceRate],
            ['Tingkat Penolakan (%)', $rejectionRate],
            ['Pengajuan Dalam Proses (%)', $processingRate],
            ['Tingkat Penyelesaian (%)', $completionRate],
            [''],
            ['RINGKASAN LOWONGAN'],
            ['Lowongan Dibuat', $totalVacancies],
            ['Status Dibuka', $openVacancies],
            ['Status Ditutup', $closedVacancies],
        ];

        $fileName = 'laporan-eksekutif-' . now()->format('Ymd-His') . '.xlsx';

        return Excel::download(
            new ExecutiveDashboardExport($rows),
            $fileName
        );
    }

}