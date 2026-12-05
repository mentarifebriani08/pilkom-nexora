
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();

            $table->foreignId('job_vacancy_id')
                  ->constrained('job_vacancies')
                  ->cascadeOnDelete();

            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->date('tanggal_lamaran');
            $table->enum('status', [
                'submitted',
                'reviewed',
                'shortlisted',
                'interview',
                'accepted',
                'rejected'
            ])->default('submitted');

            $table->text('catatan')->nullable();
            $table->string('cv_file')->nullable();
            $table->timestamps();

            $table->unique(
                ['job_vacancy_id', 'user_id'],
                'application_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
