<?php
namespace App\Console\Commands;
use App\Models\{Dosen,Mahasiswa,Prodi,RiwayatJabatan};
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class InisialisasiProdiCommand extends Command {
 protected $signature='sipolar:init-prodi {kode} {nama} {nip_kaprodi}';
 protected $description='Inisialisasi satu prodi dan dosen Kaprodi aktif; jalankan hanya setelah seeder role.';
 public function handle(): int {
    $dosen=Dosen::where('nip',$this->argument('nip_kaprodi'))->first();
    if(!$dosen){ $this->error('NIP dosen Kaprodi tidak ditemukan.');return self::FAILURE; }
    if(Prodi::where('kode_prodi','!=',$this->argument('kode'))->exists()){
        $this->error('Perintah khusus prototipe SATU prodi; data prodi lain ditemukan.');return self::FAILURE;
    }
    DB::transaction(function() use($dosen){
        $prodi=Prodi::firstOrCreate(['kode_prodi'=>$this->argument('kode')],['nama_prodi'=>$this->argument('nama')]);
        // Jangan menimpa afiliasi yang sudah diisi secara manual untuk prodi lain.
        Mahasiswa::whereNull('id_prodi')->update(['id_prodi'=>$prodi->id_prodi]);
        Dosen::whereNull('id_prodi')->update(['id_prodi'=>$prodi->id_prodi]);
        $exists=RiwayatJabatan::aktif()->where('id_prodi',$prodi->id_prodi)
            ->where('jabatan','kaprodi')->first();
        if($exists && (int)$exists->id_dosen!==(int)$dosen->id_dosen){
           throw new \RuntimeException('Sudah ada Kaprodi aktif. Akhiri jabatan sebelumnya melalui proses terkontrol.');
        }
        if(!$exists) RiwayatJabatan::create(['id_prodi'=>$prodi->id_prodi,'id_dosen'=>$dosen->id_dosen,
            'jabatan'=>'kaprodi','tanggal_mulai'=>now()->toDateString()]);
        $dosen->user->assignRole('kaprodi');
    });
    $this->info('Data prodi dan Kaprodi aktif telah disiapkan.');return self::SUCCESS;
 }
}
