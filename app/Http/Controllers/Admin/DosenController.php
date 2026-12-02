<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Dosen;
use App\Models\User;
use App\Models\Bimbingan;
use App\Models\Revisi;
use App\Models\RiwayatBimbingan;
use App\Models\PengajuanGantiBimbingan;
use App\Models\Prodi;
use Illuminate\Validation\Rule;
use app\Models\Review;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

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
    
        public function store(Request $request)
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

            $passwordSementara = Str::random(16);

            DB::transaction(function () use ($validated, $passwordSementara) {
                $user = User::create([
                    'username' => $validated['nip'],
                    'password' => Hash::make($passwordSementara),
                    'must_change_password' => true,
                    'role_legacy' => 'dosen',
                ]);

                $user->assignRole('dosen');

                Dosen::create([
                    'id_user' => $user->id_user,
                    'nip' => $validated['nip'],
                    'nama' => $validated['nama'],
                    'max_bimbingan' => $validated['max_bimbingan'],
                    'id_prodi' => $validated['id_prodi'],
                ]);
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

        $riwayatKaprodi = $dosen->riwayatJabatan()
            ->with('prodi')
            ->where('jabatan', 'kaprodi')
            ->orderByDesc('tanggal_mulai')
            ->get();

        $kaprodiAktif = $dosen->riwayatJabatan()
            ->where('jabatan', 'kaprodi')
            ->aktif()
            ->exists();

        return view('admin.dosen.show', compact(
            'dosen',
            'riwayatKaprodi',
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

        $kaprodiAktif = $dosen->riwayatJabatan()
            ->where('jabatan', 'kaprodi')
            ->aktif()
            ->exists();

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

        $sedangKaprodi = $dosen->riwayatJabatan()
            ->where('jabatan', 'kaprodi')
            ->aktif()
            ->exists();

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
    if ($dosen->riwayatJabatan()->exists()) {
    return back()->with(
        'error',
        'Dosen memiliki riwayat jabatan dan tidak dapat dihapus langsung.'
    );}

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
    public function resetPassword($id_dosen)
    {
        $dosen = Dosen::with('user')->findOrFail($id_dosen);
        abort_unless($dosen->user, 404);

        $passwordSementara = Str::random(16);
        $dosen->user->update([
            'password' => Hash::make($passwordSementara),
            'must_change_password' => true,
        ]);

        return redirect()
            ->route('admin.dosen.index')
            ->with('success', 'Password dosen berhasil direset.')
            ->with('kredensial_sementara', [
                'username' => $dosen->user->username,
                'password' => $passwordSementara,
            ]);
    }
    
}
