
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_vacancies', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->string('department')->nullable();
            $table->text('description');
            $table->text('requirements');
            $table->unsignedInteger('quota')->default(1);
            $table->date('deadline')->nullable();

            $table->enum('status', ['open', 'closed'])
                ->default('open');

            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();

            $table->index(['status', 'deadline']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_vacancies');
    }
};
