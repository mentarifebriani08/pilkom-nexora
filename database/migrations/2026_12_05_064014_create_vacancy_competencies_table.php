
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vacancy_competencies', function (Blueprint $table) {
            $table->id();

            $table->foreignId('job_vacancy_id')
                  ->constrained('job_vacancies')
                  ->cascadeOnDelete();

            $table->foreignId('competency_id')
                  ->constrained('competencies')
                  ->cascadeOnDelete();

            $table->enum('required_level', [
                'beginner',
                'intermediate',
                'advanced',
                'expert'
            ])->default('beginner');

            $table->boolean('is_mandatory')->default(true);
            $table->timestamps();

            $table->unique(
                ['job_vacancy_id', 'competency_id'],
                'vacancy_competency_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vacancy_competencies');
    }
};
