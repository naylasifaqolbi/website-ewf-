
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('executive_monthly_summaries', function (Blueprint $table) {
            $table->id();

            // Periode laporan
            $table->unsignedSmallInteger('year');
            $table->unsignedTinyInteger('month');

            // Ringkasan pengajuan
            $table->unsignedInteger('total_applications')->default(0);
            $table->unsignedInteger('internship_applications')->default(0);
            $table->unsignedInteger('job_applications')->default(0);

            // Ringkasan status pengajuan
            $table->unsignedInteger('pending_applications')->default(0);
            $table->unsignedInteger('in_selection_applications')->default(0);
            $table->unsignedInteger('accepted_applications')->default(0);
            $table->unsignedInteger('rejected_applications')->default(0);
            $table->unsignedInteger('completed_applications')->default(0);

            // Ringkasan lowongan
            $table->unsignedInteger('total_vacancies')->default(0);
            $table->unsignedInteger('open_vacancies')->default(0);
            $table->unsignedInteger('closed_vacancies')->default(0);

            // Waktu ETL terakhir
            $table->timestamp('processed_at')->nullable();

            $table->timestamps();

            // Satu ringkasan untuk setiap bulan dan tahun
            $table->unique(['year', 'month']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('executive_monthly_summaries');
    }
};
