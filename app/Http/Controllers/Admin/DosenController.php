<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Dosen;
use App\Models\Bimbingan;
use App\Models\RiwayatBimbingan;
use App\Models\PengajuanGantiBimbingan;
use App\Models\Prodi;
use Illuminate\Validation\Rule;
use App\Models\Review;
use App\Models\Jadwal;
use App\Models\ProposalVer;
use App\Models\StatusHistori;
use Illuminate\Support\Facades\DB;
use App\Services\UserService;

class DosenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dosen = Dosen::with('user')->orderBy('nama')->get();
        return view('admin.dosen.index', compact('dosen'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $prodi = Prodi::orderBy('nama_prodi')->get();
        return view('admin.dosen.create', compact('prodi'));
    }

    /**
     * Store a newly created resource in storage.
     */
    
        public function store(Request $request, UserService $userService)
        {
            $validated = $request->validate([
                'nip' => [
                    'required', 'string', 'max:30',
                    Rule::unique('dosen', 'nip'),
                    Rule::unique('users', 'username'),
                ],
                'nama' => ['required', 'string', 'max:100'],
                'max_bimbingan' => ['required', 'integer', 'min:1'],
                'id_prodi' => [
                    'required',
                    'integer',
                    Rule::exists('prodi', 'id_prodi'),
                ],
            ]);

            $passwordSementara = DB::transaction(function () use ($validated, $userService) {
                $account = $userService->createAccount($validated['nip'], 'dosen');
                $user = $account['user'];

                Dosen::create([
                    'id_user' => $user->id_user,
                    'nip' => $validated['nip'],
                    'nama' => $validated['nama'],
                    'max_bimbingan' => $validated['max_bimbingan'],
                    'id_prodi' => $validated['id_prodi'],
                ]);

                return $account['password'];
            });

            return redirect()
                ->route('admin.dosen.index')
                ->with('success', 'Dosen berhasil ditambahkan.')
                ->with('kredensial_sementara', [
                    'username' => $validated['nip'],
                    'password' => $passwordSementara,
                ]);
        }


    /**
     * Display the specified resource.
     */

    public function show(string $id)
    {
        $dosen = Dosen::with(['user', 'prodi'])->findOrFail($id);

        $kaprodiAktif = $dosen->user?->aktifKaprodi() ?? false;

        return view('admin.dosen.show', compact(
            'dosen',
            'kaprodiAktif'
        ));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $dosen = Dosen::with(['user', 'prodi'])->findOrFail($id);

        $prodi = Prodi::orderBy('nama_prodi')->get();

        $kaprodiAktif = $dosen->user?->aktifKaprodi() ?? false;

        return view('admin.dosen.edit', compact(
            'dosen',
            'prodi',
            'kaprodiAktif'
        ));
    }
    /**
     * Update the specified resource in storage.
     */

    public function update(Request $request, string $id)
    {
        $dosen = Dosen::with('user')->findOrFail($id);

        $validated = $request->validate([
            'nip' => [
                'required', 'string', 'max:30',
                Rule::unique('dosen', 'nip')
                    ->ignore($dosen->id_dosen, 'id_dosen'),
                Rule::unique('users', 'username')
                    ->ignore($dosen->id_user, 'id_user'),
            ],
            'nama' => ['required', 'string', 'max:100'],
            'max_bimbingan' => ['required', 'integer', 'min:1'],
            'id_prodi' => [
                'required',
                'integer',
                Rule::exists('prodi', 'id_prodi'),
            ],
        ]);

        $sedangKaprodi = $dosen->user?->aktifKaprodi() ?? false;

        if (
            $sedangKaprodi &&
            (int) $validated['id_prodi'] !== (int) $dosen->id_prodi
        ) {
            return back()
                ->withErrors([
                    'id_prodi' => 'Prodi Kaprodi aktif tidak dapat diubah melalui form ini.',
                ])
                ->withInput();
        }

        DB::transaction(function () use ($dosen, $validated) {
            $dosen->update([
                'nip' => $validated['nip'],
                'nama' => $validated['nama'],
                'max_bimbingan' => $validated['max_bimbingan'],
                'id_prodi' => $validated['id_prodi'],
            ]);

            $dosen->user->update([
                'username' => $validated['nip'],
            ]);
        });

        return redirect()
            ->route('admin.dosen.show', $dosen->id_dosen)
            ->with('success', 'Data dosen berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $dosen = Dosen::with('user')->findOrFail($id);

    if (Bimbingan::where('id_dosen', $id)->exists()) {
        return redirect()
            ->route('admin.dosen.index')
            ->with('error', 'Dosen tidak dapat dihapus karena masih memiliki mahasiswa bimbingan.');
    }

    if (Review::where('id_dosen', $id)->exists()) {
        return redirect()
            ->route('admin.dosen.index')
            ->with('error', 'Dosen tidak dapat dihapus karena masih memiliki riwayat review proposal.');
    }

    if (RiwayatBimbingan::where('id_dosen_lama', $id)
        ->orWhere('id_dosen_baru', $id)
        ->exists()) {
        return redirect()
            ->route('admin.dosen.index')
            ->with('error', 'Dosen tidak dapat dihapus karena masih memiliki riwayat pergantian dosen pembimbing.');
    }

    if (PengajuanGantiBimbingan::where('id_dosen_saat_ini', $id)
        ->orWhere('id_dosen_baru', $id)
        ->exists()) {
        return redirect()
            ->route('admin.dosen.index')
            ->with('error', 'Dosen tidak dapat dihapus karena masih terkait pengajuan pergantian dosen pembimbing.');
    }
    if ($dosen->user?->aktifKaprodi()) {
        return back()->with('error', 'Akun dengan role Kaprodi tidak dapat dihapus.');
    }

    // Lindungi identitas pengguna yang tercatat dalam transaksi akademik.
    $idUser = $dosen->user?->id_user;
    if ($idUser !== null && (
        Bimbingan::where('assigned_by', $idUser)->orWhere('decided_by', $idUser)->exists()
        || PengajuanGantiBimbingan::where('reviewed_by', $idUser)->exists()
        || RiwayatBimbingan::where('changed_by', $idUser)->exists()
        || StatusHistori::where('changed_by', $idUser)->exists()
        || Jadwal::where('created_by', $idUser)->exists()
        || ProposalVer::where('upload_by', $idUser)->exists()
    )) {
        return back()->with('error', 'Akun dosen masih tercatat dalam transaksi akademik dan tidak dapat dihapus.');
    }

    DB::transaction(function () use ($dosen) {
        $user = $dosen->user;

        $dosen->delete();

        if ($user) {
            $user->delete();
        }
    });

    return redirect()
        ->route('admin.dosen.index')
        ->with('success', 'Data dosen berhasil dihapus.');
    }
    public function resetPassword($id_dosen, UserService $userService)
    {
        $dosen = Dosen::with('user')->findOrFail($id_dosen);
        abort_unless($dosen->user, 404);

        $passwordSementara = $userService->resetPassword($dosen->user);
        return redirect()
        ->route('admin.dosen.index')
        ->with('success', 'Password dosen berhasil direset.')
        ->with('kredensial_sementara', [
            'username' => $dosen->user->username,
            'password' => $passwordSementara,
        ]);
    }
    
}
