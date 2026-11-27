<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        // Simpan nilai role lama sampai migrasi pengguna ke Spatie berhasil.
        Schema::table('users', fn (Blueprint $table) => $table->renameColumn('role', 'role_legacy'));
    }
    public function down(): void {
        Schema::table('users', fn (Blueprint $table) => $table->renameColumn('role_legacy', 'role'));
    }
};
