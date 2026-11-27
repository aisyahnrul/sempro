<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\PengajuanGantiBimbingan;
use App\Models\Bimbingan;
use App\Models\Proposal;
use App\Models\RiwayatJabatan;
use App\Models\User;
use Illuminate\Http\Request;
use App\Notifications\AktivitasSipolar;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class PengajuanGantiBimbinganController extends Controller
{
    private function sudahAcc(int $id_mhs): bool
    {
        return Proposal::where('id_mhs', $id_mhs)
            ->whereIn('status', ['Disetujui', 'Menunggu Jadwal', 'Terjadwal'])
            ->exists();
    }
    public function create()
    {
        $mahasiswa = Mahasiswa::with('bimbingan.dosen')
            ->where('id_user', auth()->id())
            ->firstOrFail();

        $bimbingan = $mahasiswa->bimbingan->first();

        if (!$bimbingan) {
            return redirect()
                ->route('mahasiswa.dashboard')
                ->with(
                    'error',
                    'Dosen pembimbing Anda belum ditentukan.'
                );
        }

        $pengajuanAktif = PengajuanGantiBimbingan::where('id_mhs', $mahasiswa->id_mhs)
            ->where('status', 'Diajukan')
            ->exists();
        $riwayat = PengajuanGantiBimbingan::with([
        'dosenSaatIni',
        'dosenBaru',
        ])
        ->where('id_mhs', $mahasiswa->id_mhs)
        ->orderByDesc('created_at')
        ->get();
        $sudahAcc = $this->sudahAcc($mahasiswa->id_mhs);
        return view(
            'mahasiswa.bimbingan-ganti.create',
            compact('mahasiswa', 'bimbingan', 'pengajuanAktif', 'riwayat', 'sudahAcc')
        );
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->can('pergantian.request'),403);
        $validated=$request->validate(['alasan'=>'required|string|max:1000']);
        $info=DB::transaction(function()use($validated){
        $mahasiswa=Mahasiswa::where('id_user',auth()->id())->lockForUpdate()->firstOrFail();
            $bimbingan=Bimbingan::where('id_mhs',$mahasiswa->id_mhs)->first();
            if(!$bimbingan) return ['error'=>'Dosen pembimbing belum ditentukan.'];
            if($this->sudahAcc($mahasiswa->id_mhs))
                return ['error'=>'Permohonan hanya boleh diajukan sebelum proposal ACC.'];
            if(PengajuanGantiBimbingan::where('id_mhs',$mahasiswa->id_mhs)->where('status','Diajukan')->exists())
                return ['error'=>'Masih ada permohonan yang menunggu keputusan.'];
            $p=PengajuanGantiBimbingan::create(['id_mhs'=>$mahasiswa->id_mhs,'id_dosen_saat_ini'=>$bimbingan->id_dosen,
              'alasan'=>$validated['alasan'],'status'=>'Diajukan']);
            return ['id'=>$p->id_pengajuan,'id_prodi'=>$mahasiswa->id_prodi];
        },3);
        if(isset($info['error'])) return back()->with('error',$info['error']);
        $active=RiwayatJabatan::aktif()->where('jabatan','kaprodi')
          ->where('id_prodi',$info['id_prodi'])->with('dosen')->get()->pluck('dosen.id_user')->filter()->all();
        $kaprodi=User::whereIn('id_user',$active)->get();
        $admins=User::role('admin')->get();
        Notification::send($kaprodi,new AktivitasSipolar('Permohonan pergantian pembimbing',
            'Ada permohonan baru yang perlu keputusan Anda.',route('kaprodi.pergantian.show',$info['id'],false)));
        Notification::send($admins,new AktivitasSipolar('Tembusan permohonan pembimbing',
            'Mahasiswa mengajukan pergantian, keputusan ada pada Kaprodi.',route('admin.bimbingan.pengajuan_ganti',[],false)));
        return redirect()->route('mahasiswa.bimbingan-ganti.create')
          ->with('success',$kaprodi->isEmpty() ? 'Permohonan tersimpan. Belum ada Kaprodi aktif untuk menerima notifikasi.' : 'Permohonan berhasil dikirim ke Kaprodi.');
    }
}