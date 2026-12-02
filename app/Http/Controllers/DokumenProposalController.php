<?php
namespace App\Http\Controllers;
use App\Models\{ProposalVer,RiwayatJabatan};
use Illuminate\Support\Facades\Storage;

class DokumenProposalController extends Controller {
    private function dokumen(int $id_ver, bool $unduh) {
        $versi=ProposalVer::with('proposal.mahasiswa')->findOrFail($id_ver);
        $proposal=$versi->proposal;
        $user=auth()->user();
        $mhs=$proposal->mahasiswa;
        $allowed=false;
        if($user->hasRole('mahasiswa') && (int)$mhs->id_user===(int)$user->id_user) $allowed=true;
        if($user->hasRole('dosen') && $user->dosen && $user->dosen->bimbingan()->where('id_mhs',$mhs->id_mhs)->exists()) $allowed=true;
        // if($user->hasRole('admin') && $mhs->id_prodi) $allowed=true; // ini admin bisa akses propopsal dan lihat proposal punya mahasiswa
        if($user->aktifKaprodi() && $mhs->id_prodi && RiwayatJabatan::aktif()
              ->where('jabatan','kaprodi')->where('id_dosen',$user->dosen->id_dosen)
              ->where('id_prodi',$mhs->id_prodi)->exists()) $allowed=true;
        abort_unless($allowed,403);
        $disk=Storage::disk('local'); // storage/app/private
        if(!$disk->exists($versi->file_path)) abort(404,'Berkas tidak tersedia pada penyimpanan privat.');
        $filename='proposal-'.$proposal->id_prop.'-versi-'.$versi->versi.'.pdf';
        return $unduh ? $disk->download($versi->file_path,$filename)
            : $disk->response($versi->file_path,$filename,['Content-Type'=>'application/pdf','Content-Disposition'=>'inline']);
    }
    public function preview(int $id_ver) { return $this->dokumen($id_ver,false); }
    public function download(int $id_ver) { return $this->dokumen($id_ver,true); }
}
