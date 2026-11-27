<?php
namespace App\Console\Commands;
use App\Models\ProposalVer;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
class PrivatkanPdfCommand extends Command {
 protected $signature='sipolar:privatkan-pdf {--delete-public : Hapus file publik setelah verifikasi checksum sumber dan tujuan}';
 protected $description='Salin dokumen PDF lama dari public ke local/private. Jalankan setelah backup.';
 public function handle(): int {
    $public=Storage::disk('public');$private=Storage::disk('local');$copied=0;$missing=0;$deleted=0;
    ProposalVer::orderBy('id_ver')->chunk(100,function($versi)use($public,$private,&$copied,&$missing,&$deleted){
        foreach($versi as $v){
            if(!$private->exists($v->file_path)){
                if(!$public->exists($v->file_path)){ $this->warn('Tidak ditemukan: '.$v->id_ver);$missing++;continue; }
                $stream=$public->readStream($v->file_path);
                if(!$stream || !$private->writeStream($v->file_path,$stream)){ $this->error('Gagal salin: '.$v->id_ver);$missing++; }
                else $copied++;
                if(is_resource($stream)) fclose($stream);
            }
            if($this->option('delete-public') && $private->exists($v->file_path) && $public->exists($v->file_path)){
                if(hash('sha256',$private->get($v->file_path))===hash('sha256',$public->get($v->file_path))){
                    $public->delete($v->file_path);$deleted++;
                } else { $this->error('Checksum berbeda: '.$v->id_ver);$missing++; }
            }
        }
    });
    $this->info("Tersalin: $copied; publik dihapus: $deleted; bermasalah: $missing");
    return $missing?self::FAILURE:self::SUCCESS;
 }
}
