
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('talent_competencies', function (Blueprint $table) {
            $table->id();

            $table->foreignId('talent_profile_id')
                  ->constrained('talent_profiles')
                  ->cascadeOnDelete();

            $table->foreignId('competency_id')
                  ->constrained('competencies')
                  ->cascadeOnDelete();

            $table->enum('level', [
                'beginner',
                'intermediate',
                'advanced',
                'expert'
            ])->default('beginner');

            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->unique(
                ['talent_profile_id', 'competency_id'],
                'talent_competency_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('talent_competencies');
    }
};
