<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::dropIfExists('riwayat_jabatan');
    }

    public function down(): void
    {
        Schema::create('riwayat_jabatan', function (Blueprint $table) {
            $table->id('id_riwayat_jabatan');
            $table->foreignId('id_dosen')->constrained('dosen', 'id_dosen');
            $table->foreignId('id_prodi')->constrained('prodi', 'id_prodi');
            $table->string('jabatan', 50)->default('kaprodi');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable();
            $table->foreignId('ditetapkan_oleh')->nullable()->constrained('users', 'id_user');
            $table->timestamps();
            $table->index(['id_prodi','jabatan','tanggal_mulai','tanggal_selesai'], 'jabatan_aktif_idx');
        });
    }
};
