<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\ExecutiveMonthlySummary;
use Carbon\Carbon;

class ProcessExecutiveSummary extends Command
{
    protected $signature = 'etl:executive-summary';

    protected $description = 'Mengolah data pengajuan dan lowongan untuk Executive Dashboard';

    public function handle(): int
    {
        $this->info('Memulai proses ETL Executive Dashboard...');

        // EXTRACT: Mengambil seluruh periode pengajuan
        $applicationRows = DB::table('applications')
            ->whereNotNull('submitted_at')
            ->selectRaw("
                YEAR(submitted_at) as year,
                MONTH(submitted_at) as month,
                COUNT(*) as total_applications,
                SUM(CASE WHEN application_type = 'internship' THEN 1 ELSE 0 END) as internship_applications,
                SUM(CASE WHEN application_type = 'job' THEN 1 ELSE 0 END) as job_applications,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_applications,
                SUM(CASE WHEN status = 'in_selection' THEN 1 ELSE 0 END) as in_selection_applications,
                SUM(CASE WHEN status = 'accepted' THEN 1 ELSE 0 END) as accepted_applications,
                SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected_applications,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_applications
            ")
            ->groupByRaw('YEAR(submitted_at), MONTH(submitted_at)')
            ->get();

        // EXTRACT: Mengambil data lowongan berdasarkan tanggal dibuat
        $vacancyRows = DB::table('job_vacancies')
            ->selectRaw("
                YEAR(created_at) as year,
                MONTH(created_at) as month,
                COUNT(*) as total_vacancies,
                SUM(CASE WHEN status = 'open' THEN 1 ELSE 0 END) as open_vacancies,
                SUM(CASE WHEN status = 'closed' THEN 1 ELSE 0 END) as closed_vacancies
            ")
            ->groupByRaw('YEAR(created_at), MONTH(created_at)')
            ->get();

        // TRANSFORM: Menggabungkan hasil berdasarkan tahun dan bulan
        $periods = [];

        foreach ($applicationRows as $row) {
            $key = $row->year . '-' . $row->month;

            $periods[$key] = [
                'year' => (int) $row->year,
                'month' => (int) $row->month,
                'total_applications' => (int) $row->total_applications,
                'internship_applications' => (int) $row->internship_applications,
                'job_applications' => (int) $row->job_applications,
                'pending_applications' => (int) $row->pending_applications,
                'in_selection_applications' => (int) $row->in_selection_applications,
                'accepted_applications' => (int) $row->accepted_applications,
                'rejected_applications' => (int) $row->rejected_applications,
                'completed_applications' => (int) $row->completed_applications,
                'total_vacancies' => 0,
                'open_vacancies' => 0,
                'closed_vacancies' => 0,
            ];
        }

        foreach ($vacancyRows as $row) {
            $key = $row->year . '-' . $row->month;

            if (!isset($periods[$key])) {
                $periods[$key] = [
                    'year' => (int) $row->year,
                    'month' => (int) $row->month,
                    'total_applications' => 0,
                    'internship_applications' => 0,
                    'job_applications' => 0,
                    'pending_applications' => 0,
                    'in_selection_applications' => 0,
                    'accepted_applications' => 0,
                    'rejected_applications' => 0,
                    'completed_applications' => 0,
                    'total_vacancies' => 0,
                    'open_vacancies' => 0,
                    'closed_vacancies' => 0,
                ];
            }

            $periods[$key]['total_vacancies'] = (int) $row->total_vacancies;
            $periods[$key]['open_vacancies'] = (int) $row->open_vacancies;
            $periods[$key]['closed_vacancies'] = (int) $row->closed_vacancies;
        }

        // LOAD: Membangun ulang tabel ringkasan berdasarkan data sumber terbaru
        DB::transaction(function () use ($periods) {

            // Hapus seluruh ringkasan lama.
            // Data asli applications dan job_vacancies tidak terpengaruh.
            ExecutiveMonthlySummary::query()->delete();

            // Masukkan kembali hasil ETL terbaru.
            foreach ($periods as $data) {
                ExecutiveMonthlySummary::create(array_merge($data, [
                    'processed_at' => Carbon::now(),
                ]));
            }
        });

        $this->info('Proses ETL berhasil diselesaikan.');
        $this->info('Jumlah periode yang diproses: ' . count($periods));

        return self::SUCCESS;
    }
}
