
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

            $table->foreignId('company_id')
                  ->constrained('companies')
                  ->cascadeOnDelete();

            $table->string('judul_lowongan');
            $table->text('deskripsi');
            $table->text('kualifikasi')->nullable();
            $table->enum('jenis_pekerjaan', [
                'full_time',
                'part_time',
                'internship',
                'freelance'
            ])->default('full_time');

            $table->string('lokasi')->nullable();
            $table->date('tanggal_publikasi')->nullable();
            $table->date('batas_lamaran')->nullable();

            $table->enum('status', [
                'draft',
                'published',
                'closed'
            ])->default('draft');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_vacancies');
    }
};
