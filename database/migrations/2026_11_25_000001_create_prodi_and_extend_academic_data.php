<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('prodi', function (Blueprint $table) {
            $table->id('id_prodi');
            $table->string('kode_prodi', 20)->unique();
            $table->string('nama_prodi', 150);
            $table->timestamps();
        });
        Schema::table('mahasiswa', function (Blueprint $table) {
            $table->foreignId('id_prodi')->nullable()->constrained('prodi', 'id_prodi');
            $table->unsignedSmallInteger('tahun_masuk')->nullable();
            $table->unique('id_user');
        });
        Schema::table('dosen', function (Blueprint $table) {
            $table->foreignId('id_prodi')->nullable()->constrained('prodi', 'id_prodi');
            $table->unique('id_user');
        });
        Schema::table('proposal', function (Blueprint $table) {
            $table->string('tahun_ajaran_pengajuan', 9)->nullable(); // contoh 2026/2027
            $table->enum('semester_akademik_pengajuan', ['Ganjil','Genap'])->nullable();
        });
        Schema::table('bimbingan', function (Blueprint $table) {
            $table->foreignId('decided_by')->nullable()->constrained('users', 'id_user');
            $table->timestamp('decided_at')->nullable();
            $table->unique('id_mhs'); // satu pembimbing aktif untuk satu mahasiswa
        });
    }
    public function down(): void {
        Schema::table('bimbingan', function (Blueprint $table) {
            $table->dropUnique(['id_mhs']);
            $table->dropConstrainedForeignId('decided_by');
            $table->dropColumn('decided_at');
        });
        Schema::table('proposal', fn (Blueprint $table) => $table->dropColumn(['tahun_ajaran_pengajuan','semester_akademik_pengajuan']));
        Schema::table('dosen', function (Blueprint $table) {
            $table->dropUnique(['id_user']);
            $table->dropConstrainedForeignId('id_prodi');
        });
        Schema::table('mahasiswa', function (Blueprint $table) {
            $table->dropUnique(['id_user']);
            $table->dropConstrainedForeignId('id_prodi');
            $table->dropColumn('tahun_masuk');
        });
        Schema::dropIfExists('prodi');
    }
};
