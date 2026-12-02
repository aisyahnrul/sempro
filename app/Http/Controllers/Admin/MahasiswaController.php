<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Models\User;
use App\Models\Bimbingan;
use App\Models\Proposal;
use App\Models\ProposalVer;
use App\Models\Review;
use App\Models\StatusHistori;
use App\Models\Jadwal;
use App\Models\PengajuanGantiBimbingan;
use App\Models\RiwayatBimbingan;
use App\Models\Prodi;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MahasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()  //nampilin daftar mahasiswa di halaman admin
    {
        $mahasiswa = Mahasiswa::with('user')->orderBy('nama')->get();
        return view('admin.mahasiswa.index', compact('mahasiswa')); 
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() //nampilin form tmabah mahasiswa di halaman admin
    {
        $prodi = Prodi::orderBy('nama_prodi')->get();

        return view('admin.mahasiswa.create', compact('prodi'));
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'nim' => [
                'required', 'string', 'max:20',
                Rule::unique('mahasiswa', 'nim'),
                Rule::unique('users', 'username'),
            ],
            'tahun_masuk' => [
                'required', 'integer', 'between:2000,2100',
            ],
            'semester_studi' => [
                'required', 'integer', 'min:1', 'max:14',
            ],
            'id_prodi' => [
                'required',
                'integer',
                Rule::exists('prodi', 'id_prodi'),
            ],
        ]);

        $passwordSementara = Str::random(16);

        DB::transaction(function () use ($validated, $passwordSementara) {
            $user = User::create([
                'username' => $validated['nim'],
                'password' => Hash::make($passwordSementara),
                'must_change_password' => true,
                'role_legacy' => 'mahasiswa',
            ]);

            $user->assignRole('mahasiswa');

            Mahasiswa::create([
                'id_user' => $user->id_user,
                'nama' => $validated['nama'],
                'nim' => $validated['nim'],
                'tahun_masuk' => $validated['tahun_masuk'],
                'id_prodi' => $validated['id_prodi'],
                'semester_studi' => $validated['semester_studi']
            ]);
        });

        return redirect()
            ->route('admin.mahasiswa.index')
            ->with('success', 'Mahasiswa berhasil ditambahkan.')
            ->with('kredensial_sementara', [
                'username' => $validated['nim'],
                'password' => $passwordSementara,
            ]);
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $mahasiswa = Mahasiswa::with(['user', 'prodi'])
            ->findOrFail($id);

        $proposalTerbaru = $mahasiswa->proposal()
            ->orderByDesc('id_prop')
            ->first();

        return view('admin.mahasiswa.show', compact(
            'mahasiswa',
            'proposalTerbaru'
        ));
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $mahasiswa = Mahasiswa::with(['user', 'prodi'])
            ->findOrFail($id);

        $prodi = Prodi::orderBy('nama_prodi')->get();

        return view('admin.mahasiswa.edit', compact(
            'mahasiswa',
            'prodi'
        ));
    }

    /**
     * Update the specified resource in storage.
     */

    public function update(Request $request, string $id)
    {
        $mahasiswa = Mahasiswa::with('user')->findOrFail($id);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'nim' => [
                'required', 'string', 'max:20',
                Rule::unique('mahasiswa', 'nim')
                    ->ignore($mahasiswa->id_mhs, 'id_mhs'),
                Rule::unique('users', 'username')
                    ->ignore($mahasiswa->id_user, 'id_user'),
            ],
            'tahun_masuk' => [
                'required', 'integer', 'between:2000,2100',
            ],
            'semester_studi' => [
                'required', 'integer', 'min:1', 'max:14',
            ],
            'id_prodi' => [
                'required',
                'integer',
                Rule::exists('prodi', 'id_prodi'),
            ],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        DB::transaction(function () use ($mahasiswa, $validated) {
            $mahasiswa->update([
                'nama' => $validated['nama'],
                'nim' => $validated['nim'],
                'tahun_masuk' => $validated['tahun_masuk'],
                'id_prodi' => $validated['id_prodi'],
                'semester_studi' => $validated['semester_studi']
            ]);

            $dataUser = [
                'username' => $validated['nim'],
            ];

            if (!empty($validated['password'])) {
                $dataUser['password'] = Hash::make(
                    $validated['password']
                );
            }

            $mahasiswa->user->update($dataUser);
        });

        return redirect()
            ->route('admin.mahasiswa.show', $mahasiswa->id_mhs)
            ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $mahasiswa = Mahasiswa::with('user')->findOrFail($id);
        DB::transaction(function () use ($mahasiswa) {

        // Ambil semua proposal milik mahasiswa
        $proposalIds = Proposal::where('id_mhs', $mahasiswa->id_mhs)
            ->pluck('id_prop');

        // Ambil semua versi proposal
        $versiIds = ProposalVer::whereIn('id_prop', $proposalIds)
            ->pluck('id_ver');

        // Hapus review yang terkait versi proposal
        Review::whereIn('id_ver', $versiIds)->delete();

        // Hapus versi proposal
        ProposalVer::whereIn('id_prop', $proposalIds)->delete();

        // Hapus histori status proposal
        StatusHistori::whereIn('id_prop', $proposalIds)->delete();

        // Hapus jadwal proposal
        Jadwal::whereIn('id_prop', $proposalIds)->delete();

        // Hapus proposal
        Proposal::whereIn('id_prop', $proposalIds)->delete();

        // Hapus riwayat/pengajuan pergantian dosen
        PengajuanGantiBimbingan::where('id_mhs', $mahasiswa->id_mhs)->delete();

        RiwayatBimbingan::where('id_mhs', $mahasiswa->id_mhs)->delete();

        // Hapus data bimbingan
        Bimbingan::where('id_mhs', $mahasiswa->id_mhs)->delete();

        // Simpan user untuk ikut dihapus
        $user = $mahasiswa->user;

        // Hapus mahasiswa
        $mahasiswa->delete();

        // Hapus akun user
        if ($user) {
            $user->delete();
        }
    });

    return redirect()
        ->route('admin.mahasiswa.index')
        ->with('success', 'Data mahasiswa dan seluruh data terkait berhasil dihapus.');
    }

    public function resetPassword($id_mhs)
    {
        $mahasiswa = Mahasiswa::with('user')->findOrFail($id_mhs);
        abort_unless($mahasiswa->user, 404);

        $passwordSementara = Str::random(16);
        $mahasiswa->user->update([
            'password' => Hash::make($passwordSementara),
            'must_change_password' => true,
        ]);

        return redirect()
            ->route('admin.mahasiswa.index')
            ->with('success', 'Password mahasiswa berhasil direset.')
            ->with('kredensial_sementara', [
                'username' => $mahasiswa->user->username,
                'password' => $passwordSementara,
            ]);
    }
}
