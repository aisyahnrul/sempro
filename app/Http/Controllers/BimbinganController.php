<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bimbingan;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;


class BimbinganController extends Controller
{
    public function index(Request $request) {
        $search = $request->search;

        $mahasiswa = Mahasiswa::with('bimbingan.dosen')->when($search, function ($query) use ($search){
            $query->where(function ($q) use ($search){
                $q->where('nama', 'like', "%{$search}%")->orwhere('nim', 'like', "%{$search}%");
            });
        })->orderBy('nama')->get();
        $dosen = Dosen::withCount('bimbingan')->orderBy('nama')->get();
        return view('admin.bimbingan.index', compact('mahasiswa', 'dosen'));
    }
    public function detail($id_mhs)
    {
        $mahasiswa = Mahasiswa::with('bimbingan.dosen')->findOrFail($id_mhs);

        $dosen = Dosen::orderBy('nama')->get();

        $kaprodiPenetapan = $this->kaprodiProdi($mahasiswa->id_prodi)
            ->with('dosen')->get();

        return view('admin.bimbingan.detail', compact('mahasiswa', 'dosen','kaprodiPenetapan'));
    }

    public function dosenDetail($id_dosen)
    {
        $dosen = Dosen::findOrFail($id_dosen);

        $bimbingan = $dosen->bimbingan()->with('mahasiswa.proposal')->orderBy('created_at')->get();

        return view('admin.bimbingan.dosen_detail', compact('dosen','bimbingan'));
    }
     public function store(Request $request)
    {
    $validated = $request->validate([
        'decided_by' => 'required|integer|exists:users,id_user',
        'keputusan_kaprodi_dikonfirmasi' => 'accepted',
        'id_mhs' => 'required|exists:mahasiswa,id_mhs',
        'id_dosen' => 'required|exists:dosen,id_dosen',
    ]);

    $mhs = Mahasiswa::findOrFail($validated['id_mhs']);
    $penetapan = $this->kaprodiProdi($mhs->id_prodi)
        ->whereKey($validated['decided_by'])->exists();
    if(!$penetapan) return back()->with('error','Pengambil keputusan bukan Kaprodi aktif pada prodi mahasiswa.');

    DB::transaction(function () use ($validated) {
        $dosen = Dosen::whereKey($validated['id_dosen'])->lockForUpdate()->firstOrFail();
        $mahasiswa=Mahasiswa::findOrFail($validated['id_mhs']);
        if(!$mahasiswa->id_prodi || (int)$dosen->id_prodi!==(int)$mahasiswa->id_prodi)
            abort(422,'Dosen dan mahasiswa harus satu prodi.');
        if(Bimbingan::where('id_dosen',$dosen->id_dosen)->count() >= $dosen->max_bimbingan)
            abort(422,'Kapasitas dosen pembimbing telah penuh.');

        $sudahAda = Bimbingan::where(
            'id_mhs',
            $validated['id_mhs']
        )->exists();

        if ($sudahAda) {
            abort(422, 'Mahasiswa sudah memiliki dosen pembimbing.');
        }

        Bimbingan::create([
            'id_mhs' => $validated['id_mhs'],
            'id_dosen' => $validated['id_dosen'],
            'assigned_by' => auth()->id(),
            'decided_by' => $validated['decided_by'],
            'decided_at' => now(),
        ]);
    });
    $mhsNotif = Mahasiswa::with('user')->find($validated['id_mhs']);
    $dosenNotif = Dosen::with('user')->find($validated['id_dosen']);
    if ($mhsNotif?->user) {
        $mhsNotif->user->notify(new \App\Notifications\AktivitasSipolar(
            'Dosen pembimbing ditetapkan','Pembimbing awal Anda telah ditentukan.',
            route('mahasiswa.dashboard',[],false)));
    }
    if ($dosenNotif?->user) {
        $dosenNotif->user->notify(new \App\Notifications\AktivitasSipolar(
            'Penugasan mahasiswa bimbingan','Ada mahasiswa baru yang ditugaskan kepada Anda.',
            route('dosen.bimbingan.index',[],false)));
    }

    return redirect()
        ->route('admin.bimbingan.index')
        ->with('success', 'Dosen pembimbing berhasil ditentukan.');
    }

    public function dosenDashboard()
    {
        $bimbingan = $this->bimbinganDosenSendiri();

        return view('dosen.dashboard', compact('bimbingan'));
    }

    public function dosenIndex()
    {
        $bimbingan = $this->bimbinganDosenSendiri();

        return view('dosen.bimbingan.index', compact('bimbingan'));
    }

    private function kaprodiProdi($idProdi): Builder
    {
        return User::role('kaprodi')
            ->whereHas('dosen', fn ($query) => $query
                ->whereNotNull('id_prodi')
                ->where('id_prodi', $idProdi));
    }

    private function bimbinganDosenSendiri()
    {
        $dosen = auth()->user()->dosen()->firstOrFail();

        return Bimbingan::with([
            'mahasiswa',
            'mahasiswa.proposal',
        ])->where('id_dosen', $dosen->id_dosen)->get();
    }
}
