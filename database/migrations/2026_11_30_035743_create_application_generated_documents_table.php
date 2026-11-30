<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('application_generated_documents', function (Blueprint $table) {
            $table->id();

            $table->foreignId('application_id')
                ->constrained('applications')
                ->cascadeOnDelete();

            $table->enum('document_type', [
                'loa',
                'completion_certificate',
            ]);

            $table->string('document_number')->unique();
            $table->string('file_path');
            $table->json('data_snapshot');

            $table->timestamp('issued_at');

            // Null jika dokumen diterbitkan otomatis oleh sistem.
            $table->foreignId('issued_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            // Satu dokumen aktif untuk setiap jenis pada satu pengajuan.
            $table->unique(
                ['application_id', 'document_type'],
                'application_generated_document_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('application_generated_documents');
    }
};
