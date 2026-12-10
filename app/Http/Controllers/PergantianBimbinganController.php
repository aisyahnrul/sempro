<?php

namespace App\Http\Controllers;

use App\Models\Bimbingan;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\PengajuanGantiBimbingan;
use App\Models\Proposal;
use App\Models\RiwayatBimbingan;
use App\Models\User;
use App\Notifications\AktivitasSipolar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Db;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;

class PergantianBimbinganController extends Controller {
    private function sudahAcc(int $id_mhs): bool{
        return Proposal::where('id_mhs', $id_mhs)->whereIn('status', ['Disetujui', 'Menunggu Jadwal','Terjadwal'])->exists();
    }
    private function prodiIds(): array{
        $user = auth()->user();
        abort_unless($user->aktifKaprodi(), 403);
    $idProdi = $user->dosen()->value('id_prodi');
    abort_if($idProdi === null, 403);

    return [(int) $idProdi];      
    }

    private function authorized(PengajuanGantiBimbingan $item): void
    {
        $mahasiswa = Mahasiswa::findOrFail($item->id_mhs);

        abort_unless(
            $mahasiswa->id_prodi !== null
            && in_array($mahasiswa->id_prodi, $this->prodiIds()),
            403
        );
    }    
    public function createByAdmin(int $id_mhs)
    {
        abort_unless(auth()->user()->can('pergantian.request'), 403);

        $mahasiswa = Mahasiswa::with('bimbingan.dosen')
            ->findOrFail($id_mhs);

        $bimbingan = $mahasiswa->bimbingan->first();

        if (! $bimbingan) {
            return redirect()
                ->route('admin.bimbingan.detail', $id_mhs)
                ->with('error', 'Mahasiswa belum memiliki dosen pembimbing.');
        }

        if ($this->sudahAcc($id_mhs)) {
            return redirect()
                ->route('admin.bimbingan.detail', $id_mhs)
                ->with('error', 'Pergantian pembimbing hanya dapat diajukan sebelum proposal ACC.');
        }

        $pengajuanAktif = PengajuanGantiBimbingan::where('id_mhs', $id_mhs)
            ->where('status', 'Diajukan')
            ->exists();

        if ($pengajuanAktif) {
            return redirect()
                ->route('admin.bimbingan.pengajuan_ganti')
                ->with('error', 'Masih terdapat permohonan yang menunggu keputusan Kaprodi.');
        }

        return view('admin.bimbingan.pergantian-create', compact(
            'mahasiswa',
            'bimbingan'
        ));
    }


    public function storeByAdmin(Request $request, int $id_mhs)
    {
        abort_unless(auth()->user()->can('pergantian.request'), 403);

        $validated = $request->validate([
            'alasan' => 'required|string|max:1000',
        ]);

        $info = DB::transaction(function () use ($validated, $id_mhs) {

            $mahasiswa = Mahasiswa::whereKey($id_mhs)
                ->lockForUpdate()
                ->firstOrFail();

            $bimbingan = Bimbingan::where('id_mhs', $id_mhs)
                ->lockForUpdate()
                ->first();

            if (! $bimbingan) {
                return ['error' => 'Mahasiswa belum memiliki dosen pembimbing.'];
            }

            if ($this->sudahAcc($id_mhs)) {
                return ['error' => 'Pergantian pembimbing hanya dapat diajukan sebelum proposal ACC.'];
            }

            if (PengajuanGantiBimbingan::where('id_mhs', $id_mhs)
                ->where('status', 'Diajukan')
                ->exists()) {
                return ['error' => 'Masih terdapat permohonan yang menunggu keputusan Kaprodi.'];
            }

            $pengajuan = PengajuanGantiBimbingan::create([
                'id_mhs' => $id_mhs,
                'id_dosen_saat_ini' => $bimbingan->id_dosen,
                'alasan' => $validated['alasan'],
                'status' => 'Diajukan',
                'sumber' => 'admin',
                'requested_by' => auth()->id(),
            ]);

            return [
                'id' => $pengajuan->id_pengajuan,
                'id_prodi' => $mahasiswa->id_prodi,
                'id_user_mhs' => $mahasiswa->id_user,
            ];

        }, 3);

        if (isset($info['error'])) {
            return back()
                ->withInput()
                ->with('error', $info['error']);
        }

        $kaprodi = User::role('kaprodi')
            ->whereHas('dosen', fn ($query) => $query
                ->whereNotNull('id_prodi')
                ->where('id_prodi', $info['id_prodi']))
            ->get();

        Notification::send($kaprodi, new AktivitasSipolar(
            'Permohonan pergantian pembimbing',
            'Admin mengajukan pergantian dosen pembimbing yang memerlukan keputusan Anda.',
            route('kaprodi.pergantian.show', $info['id'], false)
        ));

        $mahasiswaUser = User::find($info['id_user_mhs']);

        if ($mahasiswaUser) {
            $mahasiswaUser->notify(new AktivitasSipolar(
                'Permohonan pergantian pembimbing',
                'Admin mengajukan permohonan pergantian dosen pembimbing untuk Anda. Menunggu keputusan Kaprodi.',
                route('mahasiswa.bimbingan-ganti.create', [], false)
            ));
        }

        return redirect()
            ->route('admin.bimbingan.pengajuan_ganti')
            ->with('success', $kaprodi->isEmpty()
                ? 'Permohonan tersimpan, tetapi belum ada Kaprodi aktif untuk menerima notifikasi.'
                : 'Permohonan berhasil diajukan kepada Kaprodi.');   }    
    public function create()
    {

        $mahasiswa = Mahasiswa::with('bimbingan.dosen')
            ->where('id_user', auth()->id())
            ->firstOrFail();

        $bimbingan = $mahasiswa->bimbingan->first();

        if (! $bimbingan) {
            return redirect()->route('mahasiswa.dashboard')
                ->with('error', 'Dosen pembimbing Anda belum ditentukan.');
        }

        $pengajuanAktif = PengajuanGantiBimbingan::where('id_mhs', $mahasiswa->id_mhs)
            ->where('status', 'Diajukan')
            ->exists();

        $riwayat = PengajuanGantiBimbingan::with(['dosenSaatIni', 'dosenBaru'])
            ->where('id_mhs', $mahasiswa->id_mhs)
            ->orderByDesc('created_at')
            ->get();

        $sudahAcc = $this->sudahAcc($mahasiswa->id_mhs);

        return view('mahasiswa.bimbingan-ganti.create', compact(
            'mahasiswa', 'bimbingan', 'pengajuanAktif', 'riwayat', 'sudahAcc'
        ));
    }
    public function store(Request $request)
    {
        $validated = $request->validate(['alasan' => 'required|string|max:1000']);

        $info = DB::transaction(function () use ($validated) {
            $mahasiswa = Mahasiswa::where('id_user', auth()->id())
                ->lockForUpdate()
                ->firstOrFail();

            $bimbingan = Bimbingan::where('id_mhs', $mahasiswa->id_mhs)->first();
            if (! $bimbingan) {
                return ['error' => 'Dosen pembimbing belum ditentukan.'];
            }

            if ($this->sudahAcc($mahasiswa->id_mhs)) {
                return ['error' => 'Permohonan hanya boleh diajukan sebelum proposal ACC.'];
            }

            if (PengajuanGantiBimbingan::where('id_mhs', $mahasiswa->id_mhs)
                ->where('status', 'Diajukan')->exists()) {
                return ['error' => 'Masih ada permohonan yang menunggu keputusan.'];
            }

            $pengajuan = PengajuanGantiBimbingan::create([
                'id_mhs' => $mahasiswa->id_mhs,
                'id_dosen_saat_ini' => $bimbingan->id_dosen,
                'alasan' => $validated['alasan'],
                'status' => 'Diajukan',
                'sumber' => 'mahasiswa',
                'requested_by' => auth()->id(),
            ]);

            return ['id' => $pengajuan->id_pengajuan, 'id_prodi' => $mahasiswa->id_prodi];
        }, 3);

        if (isset($info['error'])) {
            return back()->with('error', $info['error']);
        }

        $kaprodi = User::role('kaprodi')
            ->whereHas('dosen', fn ($query) => $query
                ->whereNotNull('id_prodi')
                ->where('id_prodi', $info['id_prodi']))
            ->get();        
        $admins = User::role('admin')->get();

        Notification::send($kaprodi, new AktivitasSipolar(
            'Permohonan pergantian pembimbing',
            'Ada permohonan baru yang perlu keputusan Anda.',
            route('kaprodi.pergantian.show', $info['id'], false)
        ));

        Notification::send($admins, new AktivitasSipolar(
            'Tembusan permohonan pembimbing',
            'Mahasiswa mengajukan pergantian, keputusan ada pada Kaprodi.',
            route('admin.bimbingan.pengajuan_ganti', [], false)
        ));

        return redirect()->route('mahasiswa.bimbingan-ganti.create')
            ->with('success', $kaprodi->isEmpty()
                ? 'Permohonan tersimpan. Belum ada Kaprodi aktif untuk menerima notifikasi.'
                : 'Permohonan berhasil dikirim ke Kaprodi.');
    }
    public function pengajuanGanti()
    {
        abort_unless(auth()->user()->can('pergantian.monitor'), 403);

        $pengajuan = PengajuanGantiBimbingan::with([
            'mahasiswa', 'dosenSaatIni', 'dosenBaru',
        ])->orderByDesc('created_at')->get();

        return view('admin.bimbingan.pengajuan_ganti', compact('pengajuan'));
    }
    public function dashboard()
    {
        $prodiIds = $this->prodiIds();
        $pending = PengajuanGantiBimbingan::where('status', 'Diajukan')
            ->whereHas('mahasiswa', fn ($query) => $query->whereIn('id_prodi', $prodiIds))
            ->count();

        return view('kaprodi.dashboard', compact('pending'));
    }

    public function index()
    {
        $ids = $this->prodiIds();
        $pengajuan = PengajuanGantiBimbingan::with('mahasiswa', 'dosenSaatIni', 'dosenBaru')
            ->whereHas('mahasiswa', fn ($query) => $query->whereIn('id_prodi', $ids))
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('kaprodi.pergantian.index', compact('pengajuan'));
    }     
    public function show(int $id_pengajuan)
    {
        $pengajuan = PengajuanGantiBimbingan::with('mahasiswa', 'dosenSaatIni')
            ->findOrFail($id_pengajuan);
        $this->authorized($pengajuan);

        $dosen = Dosen::where('id_prodi', $pengajuan->mahasiswa->id_prodi)
            ->where('id_dosen', '!=', $pengajuan->id_dosen_saat_ini)
            ->withCount('bimbingan')
            ->orderBy('nama')
            ->get();

        return view('kaprodi.pergantian.show', compact('pengajuan', 'dosen'));
    }   

    public function setujui(Request $request, int $id_pengajuan)
    {
        $this->prodiIds();
        $data = $request->validate([
            'id_dosen_baru' => 'required|integer|exists:dosen,id_dosen',
            'catatan_prodi' => 'nullable|string|max:1000',
        ]);

        $info = DB::transaction(function () use ($id_pengajuan, $data) {
            $item = PengajuanGantiBimbingan::whereKey($id_pengajuan)
                ->lockForUpdate()->firstOrFail();
            $this->authorized($item);

            if ($item->status !== 'Diajukan') {
                throw ValidationException::withMessages(['status' => 'Permohonan sudah diputuskan.']);
            }

            $bimbingan = Bimbingan::where('id_mhs', $item->id_mhs)
                ->lockForUpdate()->firstOrFail();
            $latest = Proposal::where('id_mhs', $item->id_mhs)
                ->orderByDesc('created_at')->first();

            if ($latest && in_array($latest->status, ['Disetujui', 'Menunggu Jadwal', 'Terjadwal'], true)) {
                throw ValidationException::withMessages([
                    'status' => 'Pergantian hanya diizinkan sebelum proposal ACC.',
                ]);
            }

            if ((int) $bimbingan->id_dosen !== (int) $item->id_dosen_saat_ini) {
                throw ValidationException::withMessages([
                    'status' => 'Pembimbing sudah berubah sejak pengajuan dibuat.',
                ]);
            }

            if ((int) $bimbingan->id_dosen === (int) $data['id_dosen_baru']) {
                throw ValidationException::withMessages(['id_dosen_baru' => 'Pilih dosen yang berbeda.']);
            }

            $new = Dosen::whereKey($data['id_dosen_baru'])->lockForUpdate()->firstOrFail();
            $mhs = Mahasiswa::findOrFail($item->id_mhs);

            if (! $mhs->id_prodi || (int) $new->id_prodi !== (int) $mhs->id_prodi) {
                throw ValidationException::withMessages([
                    'id_dosen_baru' => 'Dosen harus berasal dari prodi yang sama.',
                ]);
            }

            if (Bimbingan::where('id_dosen', $new->id_dosen)->count() >= $new->max_bimbingan) {
                throw ValidationException::withMessages([
                    'id_dosen_baru' => 'Kapasitas dosen pengganti sudah penuh.',
                ]);
            }

            RiwayatBimbingan::create([
                'id_mhs' => $item->id_mhs,
                'id_dosen_lama' => $bimbingan->id_dosen,
                'id_dosen_baru' => $new->id_dosen,
                'changed_by' => auth()->id(),
                'alasan' => $item->alasan,
                'changed_at' => now(),
                'sumber' => $item->sumber ?? 'mahasiswa',
            ]);

            $oldId = $bimbingan->id_dosen;
            $bimbingan->update([
                'id_dosen' => $new->id_dosen,
                'assigned_by' => auth()->id(),
            ]);

            $item->update([
                'id_dosen_baru' => $new->id_dosen,
                'status' => 'Disetujui',
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
                'catatan_prodi' => $data['catatan_prodi'] ?? null,
            ]);

            return [
                'mhs' => $mhs->id_user,
                'old' => $oldId,
                'new' => $new->id_user,
                'prodi' => $mhs->id_prodi,
            ];
        }, 3);

        // Notifikasi menggunakan URL yang bisa dibuka oleh penerima.
        $mahasiswa = User::find($info['mhs']);
        if ($mahasiswa) {
            $mahasiswa->notify(new AktivitasSipolar(
                'Pergantian pembimbing disetujui',
                'Pembimbing Anda telah berubah.',
                route('mahasiswa.bimbingan-ganti.create', [], false)
            ));
        }

        $dosen = User::where('id_user', $info['new'])
            ->orWhereHas('dosen', fn ($query) => $query->where('id_dosen', $info['old']))
            ->get();
        Notification::send($dosen, new AktivitasSipolar(
            'Perubahan penugasan pembimbing',
            'Ada perubahan penugasan mahasiswa bimbingan.',
            route('dosen.bimbingan.index', [], false)
        ));

        Notification::send(User::role('admin')->get(), new AktivitasSipolar(
            'Pergantian pembimbing disetujui',
            'Kaprodi telah memutuskan permohonan.',
            route('admin.bimbingan.pengajuan_ganti', [], false)
        ));

        return redirect()->route('kaprodi.pergantian.index')
            ->with('success', 'Permohonan disetujui, penugasan dan riwayat diperbarui.');
    }

    public function tolak(Request $request, int $id_pengajuan)
    {
        $this->prodiIds();
        $data = $request->validate(['catatan_prodi' => 'required|string|max:1000']);

        $userId = DB::transaction(function () use ($id_pengajuan, $data) {
            $item = PengajuanGantiBimbingan::whereKey($id_pengajuan)
                ->lockForUpdate()->firstOrFail();
            $this->authorized($item);

            if ($item->status !== 'Diajukan') {
                throw ValidationException::withMessages(['status' => 'Permohonan sudah diputuskan.']);
            }

            $latest = Proposal::where('id_mhs', $item->id_mhs)
                ->orderByDesc('created_at')->first();

            if ($latest && in_array($latest->status, ['Disetujui', 'Menunggu Jadwal', 'Terjadwal'], true)) {
                throw ValidationException::withMessages([
                    'status' => 'Pergantian hanya diproses sebelum proposal ACC.',
                ]);
            }

            $item->update([
                'status' => 'Ditolak',
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
                'catatan_prodi' => $data['catatan_prodi'],
            ]);

            return $item->mahasiswa->id_user;
        }, 3);

        $mahasiswa = User::find($userId);
        if ($mahasiswa) {
            $mahasiswa->notify(new AktivitasSipolar(
                'Pergantian pembimbing ditolak',
                'Lihat alasan keputusan di riwayat pengajuan.',
                route('mahasiswa.bimbingan-ganti.create', [], false)
            ));
        }

        Notification::send(User::role('admin')->get(), new AktivitasSipolar(
            'Pergantian pembimbing ditolak',
            'Kaprodi telah memutuskan permohonan.',
            route('admin.bimbingan.pengajuan_ganti', [], false)
        ));

        return redirect()->route('kaprodi.pergantian.index')
            ->with('success', 'Permohonan ditolak.');
    }           
}