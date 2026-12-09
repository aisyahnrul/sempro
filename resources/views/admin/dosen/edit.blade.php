@extends('layouts.app')
@section('title','Edit Dosen')
@section('page-title','Edit Dosen')
@section('page-subtitle', 'Sistem Pengajuan Proposal SEMPRO')
@section('content')
<div class="max-w-[860px] rounded-md border border-slate-200/80 bg-white p-5  sm:p-7">
    @if ($errors->any())
        <div class="mb-5 rounded-md border px-4 py-3 text-sm font-medium border-rose-200 bg-rose-50 text-rose-800"><ul class="list-disc space-y-1 pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    <form action="{{ route('admin.dosen.update', $dosen->id_dosen) }}" method="POST">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div class="mb-5 space-y-2"><label for="nama" class="mb-1 block text-xs font-medium   text-slate-600">Nama</label><input type="text" id="nama" name="nama" value="{{ old('nama', $dosen->nama) }}" required class="w-full rounded-md border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800  outline-none transition placeholder:text-slate-400 focus:border-brand-400 focus:ring-2 focus:ring-brand-100 disabled:bg-slate-100"></div>
            <div class="mb-5 space-y-2"><label for="nip" class="mb-1 block text-xs font-medium   text-slate-600">NIP</label><input type="text" id="nip" name="nip" value="{{ old('nip', $dosen->nip) }}" required class="w-full rounded-md border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800  outline-none transition placeholder:text-slate-400 focus:border-brand-400 focus:ring-2 focus:ring-brand-100 disabled:bg-slate-100"></div>
        </div>
        <div class="mb-5 space-y-2"><label for="max_bimbingan" class="mb-1 block text-xs font-medium   text-slate-600">Maksimal Bimbingan</label><input type="number" id="max_bimbingan" name="max_bimbingan" value="{{ old('max_bimbingan', $dosen->max_bimbingan) }}" min="1" required class="w-full rounded-md border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800  outline-none transition placeholder:text-slate-400 focus:border-brand-400 focus:ring-2 focus:ring-brand-100 disabled:bg-slate-100"></div>
        <div>
            <label for="id_prodi"
                class="block text-sm font-medium text-slate-700">
                Program Studi
            </label>

            <select name="id_prodi"
                    id="id_prodi"
                    required
                    class="mt-2 w-full rounded-md border border-slate-200 bg-white px-4 py-3 text-sm focus:border-brand-500 focus:ring-brand-200">

                <option value="">Pilih Program Studi</option>

                @foreach($prodi as $prodi)
                    <option value="{{ $prodi->id_prodi }}"
                        @selected(old('id_prodi', $dosen->id_prodi) == $prodi->id_prodi)>
                        {{ $prodi->nama_prodi }}
                    </option>
                @endforeach
            </select>

            @error('id_prodi')
                <p class="mt-2 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>
        <div class="rounded-md border border-brand-100    p-4 text-sm leading-relaxed text-brand-900 sm:p-5 bg-white"><p class="text-xs leading-relaxed text-slate-500">Password tidak diubah melalui form ini. Jika dosen lupa password,
            Prodi dapat menggunakan tombol <b>Reset Password</b> di bawah.
            Pastikan pengguna mengubah password setelah akun direset.</p></div>
        <div class="mt-6 flex flex-wrap items-center gap-3"><button class="inline-flex min-h-10 items-center justify-center gap-2 rounded-md px-4 py-2.5 text-center text-sm font-semibold transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-200 disabled:cursor-not-allowed disabled:opacity-60 border border-brand-700 bg-brand-700 text-white   hover:bg-brand-800" type="submit">Simpan Perubahan</button><a class="inline-flex min-h-10 items-center justify-center gap-2 rounded-md px-4 py-2.5 text-center text-sm font-semibold transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-200 disabled:cursor-not-allowed disabled:opacity-60 border border-slate-200 bg-white text-slate-700 hover:border-brand-300 hover:bg-brand-50 hover:text-brand-800" href="{{ route('admin.dosen.index') }}">Batal</a></div>

        @if($kaprodiAktif)
            <div class="rounded-md border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                Dosen ini memiliki role Kaprodi. Program studi tidak dapat diubah
                selama role tersebut masih diberikan kepada akun ini.
            </div>
        @endif

    </form>
        <form action="{{ route('admin.dosen.reset-password', $dosen->id_dosen) }}"
        method="POST"
       
        onsubmit="return confirm('Yakin ingin mereset password dosen ini?');">
        @csrf
        @method('PUT')

        <button type="submit" class="inline-flex min-h-10 items-center justify-center gap-2 rounded-md px-4 py-2.5 text-center text-sm font-semibold transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-200 disabled:cursor-not-allowed disabled:opacity-60 border border-slate-200 bg-white text-slate-700 hover:border-brand-300 hover:bg-brand-50 hover:text-brand-800 min-h-9 px-3 py-1.5 text-xs">
            Reset Password
        </button>
        </form>
</div>
@endsection
