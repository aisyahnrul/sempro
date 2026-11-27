
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('mahasiswa', 'semester_studi')) {
            Schema::table('mahasiswa', function (Blueprint $table) {
                $table->unsignedTinyInteger('semester_studi')
                    ->nullable()
                    ->after('tahun_masuk');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('mahasiswa', 'semester_studi')) {
            Schema::table('mahasiswa', function (Blueprint $table) {
                $table->dropColumn('semester_studi');
            });
        }
    }
};
