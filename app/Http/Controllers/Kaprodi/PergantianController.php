<?php
namespace App\Http\Controllers\Kaprodi;

use App\Http\Controllers\Controller;
use App\Models\{Bimbingan,Dosen,Mahasiswa,PengajuanGantiBimbingan,Proposal,RiwayatBimbingan,RiwayatJabatan,User};
use App\Notifications\AktivitasSipolar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;

class PergantianController extends Controller {
    private function prodiIds(): array {
        $user = auth()->user();
        abort_unless($user->can('pergantian.decide') && $user->aktifKaprodi(),403);
        return RiwayatJabatan::aktif()->where('jabatan','kaprodi')
            ->where('id_dosen',$user->dosen->id_dosen)->pluck('id_prodi')->all();
    }
    private function authorized(PengajuanGantiBimbingan $item): void {
        $mhs = Mahasiswa::findOrFail($item->id_mhs);
        abort_unless($mhs->id_prodi !== null && in_array($mhs->id_prodi, $this->prodiIds()),403);
    }
    public function dashboard() {
        $prodiIds = $this->prodiIds();
        $pending = PengajuanGantiBimbingan::where('status','Diajukan')
            ->whereHas('mahasiswa',fn($q)=>$q->whereIn('id_prodi',$prodiIds))->count();
        return view('kaprodi.dashboard',compact('pending'));
    }
    public function index() {
        $ids=$this->prodiIds();
        $pengajuan=PengajuanGantiBimbingan::with('mahasiswa','dosenSaatIni','dosenBaru')
            ->whereHas('mahasiswa',fn($q)=>$q->whereIn('id_prodi',$ids))
            ->orderByDesc('created_at')->paginate(15);
        return view('kaprodi.pergantian.index',compact('pengajuan'));
    }
    public function show(int $id_pengajuan) {
        $pengajuan=PengajuanGantiBimbingan::with('mahasiswa','dosenSaatIni')->findOrFail($id_pengajuan);
        $this->authorized($pengajuan);
        $dosen=Dosen::where('id_prodi',$pengajuan->mahasiswa->id_prodi)
            ->where('id_dosen','!=',$pengajuan->id_dosen_saat_ini)
            ->withCount('bimbingan')->orderBy('nama')->get();
        return view('kaprodi.pergantian.show',compact('pengajuan','dosen'));
    }
    public function setujui(Request $request,int $id_pengajuan) {
        $this->prodiIds();
        $data=$request->validate(['id_dosen_baru'=>'required|integer|exists:dosen,id_dosen','catatan_prodi'=>'nullable|string|max:1000']);
        $info=DB::transaction(function() use ($id_pengajuan,$data) {
            $item=PengajuanGantiBimbingan::whereKey($id_pengajuan)->lockForUpdate()->firstOrFail();
            $this->authorized($item);
            if($item->status!=='Diajukan') throw ValidationException::withMessages(['status'=>'Permohonan sudah diputuskan.']);
            $bimbingan=Bimbingan::where('id_mhs',$item->id_mhs)->lockForUpdate()->firstOrFail();
            $latest=Proposal::where('id_mhs',$item->id_mhs)->orderByDesc('created_at')->first();
            if($latest && in_array($latest->status,['Disetujui','Menunggu Jadwal','Terjadwal'],true))
                throw ValidationException::withMessages(['status'=>'Pergantian hanya diizinkan sebelum proposal ACC.']);
            if((int)$bimbingan->id_dosen!==(int)$item->id_dosen_saat_ini)
                throw ValidationException::withMessages(['status'=>'Pembimbing sudah berubah sejak pengajuan dibuat.']);
            if((int)$bimbingan->id_dosen===(int)$data['id_dosen_baru'])
                throw ValidationException::withMessages(['id_dosen_baru'=>'Pilih dosen yang berbeda.']);
            $new=Dosen::whereKey($data['id_dosen_baru'])->lockForUpdate()->firstOrFail();
            $mhs=Mahasiswa::findOrFail($item->id_mhs);
            if(!$mhs->id_prodi || (int)$new->id_prodi!==(int)$mhs->id_prodi)
                throw ValidationException::withMessages(['id_dosen_baru'=>'Dosen harus berasal dari prodi yang sama.']);
            if(Bimbingan::where('id_dosen',$new->id_dosen)->count() >= $new->max_bimbingan)
                throw ValidationException::withMessages(['id_dosen_baru'=>'Kapasitas dosen pengganti sudah penuh.']);
            RiwayatBimbingan::create([
                'id_mhs'=>$item->id_mhs,'id_dosen_lama'=>$bimbingan->id_dosen,
                'id_dosen_baru'=>$new->id_dosen,'changed_by'=>auth()->id(),
                'alasan'=>$item->alasan,'changed_at'=>now(),'sumber'=>'mahasiswa',
            ]);
            $oldId=$bimbingan->id_dosen;
            $bimbingan->update(['id_dosen'=>$new->id_dosen,'assigned_by'=>auth()->id()]);
            $item->update(['id_dosen_baru'=>$new->id_dosen,'status'=>'Disetujui',
                'reviewed_by'=>auth()->id(),'reviewed_at'=>now(),
                'catatan_prodi'=>$data['catatan_prodi']??null]);
            return ['mhs'=>$mhs->id_user,'old'=>$oldId,'new'=>$new->id_user,'prodi'=>$mhs->id_prodi];
        },3);
        // Notifikasi sesuai hak akses; jangan arahkan Admin/Dosen ke halaman mahasiswa.
        $mahasiswa=User::find($info['mhs']);
        if($mahasiswa) $mahasiswa->notify(new AktivitasSipolar('Pergantian pembimbing disetujui',
            'Pembimbing Anda telah berubah.',route('mahasiswa.bimbingan-ganti.create',[],false)));
        $dosen=User::where('id_user',$info['new'])
            ->orWhereHas('dosen',fn($q)=>$q->where('id_dosen',$info['old']))->get();
        Notification::send($dosen,new AktivitasSipolar('Perubahan penugasan pembimbing',
            'Ada perubahan penugasan mahasiswa bimbingan.',route('dosen.bimbingan.index',[],false)));
        Notification::send(User::role('admin')->get(),new AktivitasSipolar('Pergantian pembimbing disetujui',
            'Kaprodi telah memutuskan permohonan.',route('admin.bimbingan.pengajuan_ganti',[],false)));
        return redirect()->route('kaprodi.pergantian.index')->with('success','Permohonan disetujui, penugasan dan riwayat diperbarui.');
    }
    public function tolak(Request $request,int $id_pengajuan) {
        $this->prodiIds();
        $data=$request->validate(['catatan_prodi'=>'required|string|max:1000']);
        $userId=DB::transaction(function() use($id_pengajuan,$data) {
            $item=PengajuanGantiBimbingan::whereKey($id_pengajuan)->lockForUpdate()->firstOrFail();
            $this->authorized($item);
            if($item->status!=='Diajukan') throw ValidationException::withMessages(['status'=>'Permohonan sudah diputuskan.']);
            $latest=Proposal::where('id_mhs',$item->id_mhs)->orderByDesc('created_at')->first();
            if($latest && in_array($latest->status,['Disetujui','Menunggu Jadwal','Terjadwal'],true))
                throw ValidationException::withMessages(['status'=>'Pergantian hanya diproses sebelum proposal ACC.']);
            $item->update(['status'=>'Ditolak','reviewed_by'=>auth()->id(),
                'reviewed_at'=>now(),'catatan_prodi'=>$data['catatan_prodi']]);
            return $item->mahasiswa->id_user;
        },3);
        $mahasiswa=User::find($userId);
        if($mahasiswa) $mahasiswa->notify(new AktivitasSipolar('Pergantian pembimbing ditolak',
            'Lihat alasan keputusan di riwayat pengajuan.',route('mahasiswa.bimbingan-ganti.create',[],false)));
        Notification::send(User::role('admin')->get(),new AktivitasSipolar('Pergantian pembimbing ditolak',
            'Kaprodi telah memutuskan permohonan.',route('admin.bimbingan.pengajuan_ganti',[],false)));
        return redirect()->route('kaprodi.pergantian.index')->with('success','Permohonan ditolak.');
    }
}
