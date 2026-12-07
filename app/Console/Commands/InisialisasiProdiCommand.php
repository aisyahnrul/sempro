<?php

namespace App\Console\Commands;

use App\Models\{Dosen, Mahasiswa, Prodi, User};
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class InisialisasiProdiCommand extends Command
{
    protected $signature = 'sipolar:init-prodi {kode} {nama} {nip_kaprodi}';
    protected $description = 'Inisialisasi satu prodi dan role Kaprodi sesuai penetapan institusi; jalankan setelah seeder role.';

    public function handle(): int
    {
        $dosen = Dosen::with('user')->where('nip', $this->argument('nip_kaprodi'))->first();
        if (!$dosen || !$dosen->user || !$dosen->user->hasRole('dosen')) {
            $this->error('NIP harus merujuk pada dosen yang memiliki akun dengan role dosen.');
            return self::FAILURE;
        }

        if (!Role::where('name', 'kaprodi')->where('guard_name', 'web')->exists()) {
            $this->error('Role kaprodi belum tersedia. Siapkan role terlebih dahulu.');
            return self::FAILURE;
        }

        if (Prodi::where('kode_prodi', '!=', $this->argument('kode'))->exists()) {
            $this->error('Perintah khusus prototipe SATU prodi; data prodi lain ditemukan.');
            return self::FAILURE;
        }

        try {
            DB::transaction(function () use ($dosen) {
                $prodi = Prodi::firstOrCreate(
                    ['kode_prodi' => $this->argument('kode')],
                    ['nama_prodi' => $this->argument('nama')]
                );

                if ($dosen->id_prodi !== null && (int) $dosen->id_prodi !== (int) $prodi->id_prodi) {
                    throw new \RuntimeException('Dosen Kaprodi harus berasal dari prodi yang sama.');
                }

                // Satu prodi: jangan memberikan role kepada dosen lain jika sudah ada Kaprodi.
                if (User::role('kaprodi')->where('id_user', '!=', $dosen->id_user)->exists()) {
                    throw new \RuntimeException('Sudah ada pemilik role kaprodi lain. Perubahan role harus dilakukan oleh pengelola sistem yang berwenang.');
                }

                // Jangan menimpa afiliasi yang sudah diisi secara manual.
                Mahasiswa::whereNull('id_prodi')->update(['id_prodi' => $prodi->id_prodi]);
                Dosen::whereNull('id_prodi')->update(['id_prodi' => $prodi->id_prodi]);

                $dosen->user->assignRole('kaprodi');
            });
        } catch (\RuntimeException $e) {
            $this->error($e->getMessage());
            return self::FAILURE;
        }

        $this->info('Data prodi dan role Kaprodi telah disiapkan.');
        return self::SUCCESS;
    }
}
