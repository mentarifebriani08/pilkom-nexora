
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('job_vacancies', function (Blueprint $table) {
            $table->enum('status_verifikasi', [
                'pending',
                'approved',
                'rejected',
            ])->default('pending')->after('status');

            $table->text('catatan_verifikasi')
                ->nullable()
                ->after('status_verifikasi');
        });

        // Pertahankan lowongan lama agar tetap tersedia.
        // Semua lowongan yang sudah ada dianggap telah disetujui.
        DB::table('job_vacancies')->update([
            'status_verifikasi' => 'approved',
        ]);
    }

    public function down(): void
    {
        Schema::table('job_vacancies', function (Blueprint $table) {
            $table->dropColumn([
                'status_verifikasi',
                'catatan_verifikasi',
            ]);
        });
    }
};
