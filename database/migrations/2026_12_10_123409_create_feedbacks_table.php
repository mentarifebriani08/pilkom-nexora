
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feedbacks', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->string('judul');
            $table->text('pesan');

            $table->enum('kategori', [
                'layanan',
                'lowongan',
                'pengembangan_talenta',
                'kebutuhan_sumber_daya',
                'lainnya'
            ]);

            $table->enum('status', [
                'baru',
                'ditinjau',
                'ditindaklanjuti',
                'selesai'
            ])->default('baru');

            $table->text('catatan_admin')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feedbacks');
    }
};
