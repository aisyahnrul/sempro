<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
Schema::table('pengajuan_ganti_bimbingan', function (Blueprint $table) {
            $table->string('sumber', 20)
                ->default('mahasiswa')
                ->after('alasan');

            $table->foreignId('requested_by')
                ->nullable()
                ->constrained('users', 'id_user')
                ->nullOnDelete()
                ->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengajuan_ganti_bimbingan', function (Blueprint $table) {
            $table->dropForeign(['requested_by']);
            $table->dropColumn(['sumber', 'requested_by']);
        });
    }
};
