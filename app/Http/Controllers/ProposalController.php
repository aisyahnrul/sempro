<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\Proposal;
use App\Models\ProposalVer;
use App\Models\Review;
use App\Models\StatusHistori;
use Illuminate\Http\Request;
use App\Models\User;
use App\Notifications\AktivitasSipolar;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\DB;

class ProposalController extends Controller
{
    private function mahasiswaSendiri(): Mahasiswa
    {
        return Mahasiswa::where('id_user', auth()->id())->firstOrFail();
    }

    private function pastikanBimbingan(Dosen $dosen, Proposal $proposal): void
    {
        abort_unless(
            $dosen->bimbingan()->where('id_mhs', $proposal->id_mhs)->exists(),
            403,
            'Anda tidak memiliki akses ke proposal ini.'
        );
    }

    private function notifikasiPembimbing(
        Mahasiswa $mahasiswa,
        string $judul,
        string $pesan
    ): void {
        $bimbingan = $mahasiswa->bimbingan()
            ->with('dosen.user')
            ->first();

        $dosenUser = $bimbingan?->dosen?->user;

        if ($dosenUser) {
            $dosenUser->notify(new AktivitasSipolar(
                $judul,
                $pesan,
                route('dosen.bimbingan.index', [], false)
            ));
        }
    }
    // Pengajuan dan revisi mahasiswa.
    public function index(){
        $mahasiswa = $this->mahasiswaSendiri();

        $proposal = $mahasiswa->proposal()
            ->with([
                'proposalVer.reviews',
                'statusHistori',
                'jadwal'
            ])
            ->latest()
            ->first();

        return view('mahasiswa.proposal.index', compact('proposal'));
    }

    public function create()
    {
        $mahasiswa = $this->mahasiswaSendiri();
        if (!$mahasiswa->bimbingan()->exists()){
            return redirect()->route('mahasiswa.dashboard')->with('error', 'Dosen Pembimbing belum ditentukan oleh Prodi.');
        }
        // Satu mahasiswa hanya boleh punya satu proposal
        if ($mahasiswa->proposal()->exists()) {
            return redirect()
                ->route('mahasiswa.proposal.index')
                ->with('error', 'Anda sudah memiliki pengajuan proposal.');
        }

        return view('mahasiswa.proposal.create');
    }

    public function store(Request $request)
    {
        $mahasiswa = $this->mahasiswaSendiri();
        if (!$mahasiswa->bimbingan()->exists()){
            return redirect()->route('mahasiswa.dashboard')->with('error', 'Dosen Pembimbing belum ditentukan oleh Prodi.');
        }

        // Cegah mahasiswa membuat proposal kedua
        if ($mahasiswa->proposal()->exists()) {
            return redirect()
                ->route('mahasiswa.proposal.index')
                ->with('error', 'Anda sudah memiliki pengajuan proposal.');
        }

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'file_proposal' => 'required|file|mimes:pdf|max:10240',

            'tahun_ajaran_pengajuan' => [
                'required',
                'regex:/^20[0-9]{2}\/20[0-9]{2}$/',
            ],

            'semester_akademik_pengajuan' => 'required|in:Ganjil,Genap',
        ]);
        $filePath = $request->file('file_proposal')
            ->store('proposals', 'local');

        DB::transaction(function () use (
            $mahasiswa,
            $validated,
            $filePath
        ) {
            // 1. Buat proposal
            $proposal = Proposal::create([
                'id_mhs' => $mahasiswa->id_mhs,
                'judul' => $validated['judul'],
                'tahun_ajaran_pengajuan' => $validated['tahun_ajaran_pengajuan'],
                'semester_akademik_pengajuan' => $validated['semester_akademik_pengajuan'],
                'status' => 'Diajukan',
            ]);

            // 2. Simpan versi pertama proposal
            ProposalVer::create([
                'id_prop' => $proposal->id_prop,
                'versi' => 1,
                'file_path' => $filePath,
                'upload_by' => auth()->id(),
                'uploaded_at' => now(),
            ]);

            // 3. Simpan histori status
            StatusHistori::create([
                'id_prop' => $proposal->id_prop,
                'status' => 'Diajukan',
                'changed_by' => auth()->id(),
                'changed_at' => now(),
                'note' => 'Pengajuan proposal awal.',
            ]);
        });
        $this->notifikasiPembimbing(
            $mahasiswa,
            'Pengajuan proposal baru',
            'Mahasiswa bimbingan Anda telah mengajukan proposal yang perlu ditinjau.'
        );
        return redirect()
            ->route('mahasiswa.proposal.index')
            ->with('success', 'Proposal berhasil diajukan.');
    }
    public function revisi()
    {
        $mahasiswa = $this->mahasiswaSendiri();

        $proposal = $mahasiswa->proposal()
            ->with([
                'proposalVer.reviews.dosen',
                'statusHistori',
            ])
            ->first();

        if (!$proposal) {
            return redirect()
                ->route('mahasiswa.proposal.index')
                ->with('error', 'Anda belum memiliki proposal.');
        }

        $versiProposal = $proposal->proposalVer()
            ->with(['reviews.dosen'])
            ->orderBy('versi')
            ->get();

        return view('mahasiswa.proposal.revisi', compact(
            'proposal',
            'versiProposal'
        ));
    }

    public function uploadRevisi(Request $request)
    {
        $mahasiswa = $this->mahasiswaSendiri();

        $proposal = $mahasiswa->proposal()->firstOrFail();

        if ($proposal->status !== 'Revisi') {
            return redirect()
                ->route('mahasiswa.proposal.index')
                ->with('error', 'Proposal belum dapat direvisi.');
        }

        $validated = $request->validate([
            'file_proposal' => 'required|file|mimes:pdf|max:10240',
        ]);

        $filePath = $request->file('file_proposal')
            ->store('proposals', 'local');

        $versiTerbaru = $proposal->proposalVer()
            ->orderByDesc('versi')
            ->first();

        $versiBaru = $versiTerbaru
            ? $versiTerbaru->versi + 1
            : 1;

        DB::transaction(function () use (
            $proposal,
            $filePath,
            $versiBaru
        ) {
            ProposalVer::create([
                'id_prop' => $proposal->id_prop,
                'versi' => $versiBaru,
                'file_path' => $filePath,
                'upload_by' => auth()->id(),
                'uploaded_at' => now(),
            ]);

            $proposal->update([
                'status' => 'Ditinjau Ulang',
            ]);

            StatusHistori::create([
                'id_prop' => $proposal->id_prop,
                'status' => 'Ditinjau Ulang',
                'changed_by' => auth()->id(),
                'changed_at' => now(),
                'note' => 'Mahasiswa mengunggah proposal hasil revisi versi ' . $versiBaru . '.',
            ]);
        });
        $this->notifikasiPembimbing(
            $mahasiswa,
            'Proposal revisi diterima',
            'Mahasiswa bimbingan Anda telah mengunggah proposal hasil revisi untuk ditinjau kembali.'
        );
        return redirect()
            ->route('mahasiswa.proposal.index')
            ->with('success', 'Proposal revisi berhasil diunggah.');
    }

 
    // Review dan persetujuan dosen pembimbing.
    public function reviewShow($id)
    {
        $user = auth()->user();
        $dosen = $user->dosen()->firstOrFail();

        $proposal = Proposal::with([
            'mahasiswa',
            'proposalVer.reviews',
            'statusHistori',
        ])->findOrFail($id);

        $this->pastikanBimbingan($dosen, $proposal);

        $versiProposal = $proposal->proposalVer()->with(['reviews.dosen'])
            ->orderByDesc('versi')
            ->get();

        return view('dosen.review.show', compact(
            'proposal',
            'versiProposal',
            'dosen'
        ));
    }
    public function reviewFile(int $id_ver)
    {
        return app(\App\Http\Controllers\DokumenProposalController::class)->preview($id_ver);
    }

    public function reviewStore(Request $request, $id)
    {
        $user = auth()->user();
        $dosen = $user->dosen()->firstOrFail();

        $proposal = Proposal::with('mahasiswa')->findOrFail($id);

        // Pastikan proposal milik mahasiswa bimbingan dosen
        $this->pastikanBimbingan($dosen, $proposal);

        // Proposal hanya bisa direview pada status ini
        if (!in_array($proposal->status, ['Diajukan', 'Ditinjau Ulang'])) {
            return redirect()
                ->route('dosen.review.show', $proposal->id_prop)
                ->with('error', 'Proposal tidak dapat direview pada status saat ini.');
        }

        $validated = $request->validate([
            'action' => 'required|in:revisi,setuju',
            'komentar' => 'nullable|string|max:255',
        ]);
        $permission = $validated['action'] === 'setuju'
            ? 'proposal.approve'
            : 'proposal.review';

        \Illuminate\Support\Facades\Gate::authorize($permission);
        // Jika dosen meminta revisi, komentar wajib diisi
        if (
            $validated['action'] === 'revisi' &&
            empty($validated['komentar'])
        ) {
            return back()
                ->withErrors([
                    'komentar' => 'Komentar wajib diisi jika meminta revisi.'
                ])
                ->withInput();
        }

        // Ambil versi P$versiProposal
        $versiProposal = $proposal->proposalVer()->with(['reviews.dosen'])
            ->orderByDesc('versi')
            ->firstOrFail();

        DB::transaction(function () use (
            $proposal,
            $dosen,
            $versiProposal,
            $validated
        ) {

            // Simpan komentar jika ada
            if (!empty($validated['komentar'])) {
                Review::create([
                    'id_ver' => $versiProposal->id_ver,
                    'id_dosen' => $dosen->id_dosen,
                    'komentar' => $validated['komentar'],
                ]);
            }

            // Tentukan status berdasarkan tombol yang dipilih
            if ($validated['action'] === 'revisi') {

                $status = 'Revisi';
                $note = 'Dosen meminta mahasiswa melakukan revisi.';

            } else {

                $status = 'Disetujui';
                $note = 'Proposal disetujui oleh dosen pembimbing.';
            }

            // Update status proposal
            $proposal->update([
                'status' => $status,
            ]);

            // Simpan histori status
            StatusHistori::create([
                'id_prop' => $proposal->id_prop,
                'status' => $status,
                'changed_by' => auth()->id(),
                'changed_at' => now(),
                'note' => $note,
            ]);
        });
        // $this->notifikasiPembimbing(
        //     $mahasiswa,
        //     'Proposal revisi diterima',
        //     'Mahasiswa bimbingan Anda telah mengunggah proposal hasil revisi untuk ditinjau kembali.'
        // );
        $mahasiswaUser = $proposal->mahasiswa->user;

        if ($validated['action'] === 'revisi') {
            if ($mahasiswaUser) {
                $mahasiswaUser->notify(new AktivitasSipolar(
                    'Proposal memerlukan revisi',
                    'Dosen pembimbing telah memberikan catatan perbaikan proposal.',
                    route('mahasiswa.proposal.revisi', [], false)
                ));
            }
        } else {
            if ($mahasiswaUser) {
                $mahasiswaUser->notify(new AktivitasSipolar(
                    'Proposal disetujui',
                    'Proposal Anda telah disetujui oleh dosen pembimbing dan menunggu penjadwalan SEMPRO.',
                    route('mahasiswa.proposal.index', [], false)
                ));
            }

            Notification::send(
                User::role('admin')->get(),
                new AktivitasSipolar(
                    'Proposal siap dijadwalkan',
                    'Terdapat proposal yang telah disetujui dan siap dijadwalkan.',
                    route('admin.jadwal.index', [], false)
                )
            );
        }
        $pesan = $validated['action'] === 'revisi'
            ? 'Proposal dikembalikan untuk revisi.'
            : 'Proposal berhasil disetujui.';

        return redirect()
            ->route('dosen.review.show', $proposal->id_prop)
            ->with('success', $pesan);
    }

    // Monitoring administratif tanpa akses isi PDF.
    public function monitoring()
    {
        $proposal = Proposal::with([
            'mahasiswa',
            'mahasiswa.bimbingan.dosen',
            'proposalVer',
        ])
        ->orderByDesc('id_prop')
        ->get();

        return view('admin.monitoring.index', compact('proposal'));
    }
}
