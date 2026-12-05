
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('talent_matches', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->foreignId('job_vacancy_id')
                  ->constrained('job_vacancies')
                  ->cascadeOnDelete();

            $table->decimal('match_score', 5, 2)->default(0);

            $table->enum('match_status', [
                'recommended',
                'viewed',
                'applied',
                'not_recommended'
            ])->default('recommended');

            $table->timestamp('matched_at')->nullable();
            $table->timestamps();

            $table->unique(
                ['user_id', 'job_vacancy_id'],
                'talent_match_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('talent_matches');
    }
};
