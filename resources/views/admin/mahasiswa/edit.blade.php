@extends('layouts.app')
@section('title','Edit Mahasiswa')
@section('page-title','Edit Mahasiswa')
@section('page-subtitle', 'Sistem Pengajuan Proposal SEMPRO')
@section('content')
<div class="max-w-[860px] rounded-md border border-slate-200/80 bg-white p-5  sm:p-7">
    @if ($errors->any())
        <div class="mb-5 rounded-md border px-4 py-3 text-sm font-medium border-rose-200 bg-rose-50 text-rose-800"><ul class="list-disc space-y-1 pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    <form action="{{ route('admin.mahasiswa.update', $mahasiswa->id_mhs) }}" method="POST">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div class="mb-5 space-y-2"><label for="nama" class="mb-1 block text-xs font-medium   text-slate-600">Nama</label><input type="text" id="nama" name="nama" value="{{ old('nama', $mahasiswa->nama) }}" required class="w-full rounded-md border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800  outline-none transition placeholder:text-slate-400 focus:border-brand-400 focus:ring-2 focus:ring-brand-100 disabled:bg-slate-100"></div>
            <div class="mb-5 space-y-2"><label for="nim" class="mb-1 block text-xs font-medium   text-slate-600">NIM</label><input type="text" id="nim" name="nim" value="{{ old('nim', $mahasiswa->nim) }}" required class="w-full rounded-md border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800  outline-none transition placeholder:text-slate-400 focus:border-brand-400 focus:ring-2 focus:ring-brand-100 disabled:bg-slate-100"></div>
        </div>
        <div>
            <label for="tahun_masuk"
                class="block text-sm font-medium text-slate-700">
                Tahun Masuk
            </label>

            <input type="number"
                name="tahun_masuk"
                id="tahun_masuk"
                min="2000"
                max="2100"
                value="{{ old('tahun_masuk', $mahasiswa->tahun_masuk) }}"
                required
                class="mt-2 w-full rounded-md border border-slate-200 px-4 py-3 text-sm focus:border-brand-500 focus:ring-brand-200">

            @error('tahun_masuk')
                <p class="mt-2 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

{{-- SEMESTER STUDI --}}
<div>
    <label for="semester_studi"
           class="block text-sm font-medium text-slate-700">
        Semester Studi
        <span class="text-rose-500">*</span>
    </label>

    <p class="mt-1 text-xs text-slate-500">
        Semester kuliah mahasiswa saat ini.
    </p>

    <select
        name="semester_studi"
        id="semester_studi"
        required
        class="mt-2 w-full rounded-md border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-100"
    >
        <option value="">Pilih Semester</option>

        @for($semester = 1; $semester <= 14; $semester++)
            <option
                value="{{ $semester }}"
                @selected(old('semester_studi', $mahasiswa->semester_studi) == $semester)
            >
                Semester {{ $semester }}
            </option>
        @endfor
    </select>

    @error('semester_studi')
        <p class="mt-2 text-xs font-semibold text-rose-600">
            {{ $message }}
        </p>
    @enderror
</div>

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
                        @selected(old('id_prodi', $mahasiswa->id_prodi) == $prodi->id_prodi)>
                        {{ $prodi->nama_prodi }}
                    </option>
                @endforeach
            </select>

            @error('id_prodi')
                <p class="mt-2 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>
        <div class="rounded-md border border-brand-100    p-4 text-sm leading-relaxed text-brand-900 sm:p-5 bg-white"><p class="text-xs leading-relaxed text-slate-500">Password tidak diubah melalui form ini. Jika mahasiswa lupa password,
            Prodi dapat menggunakan tombol <b>Reset Password</b> di bawah.
            Pastikan pengguna mengubah password setelah akun direset.</p></div>
        <div class="mt-6 flex flex-wrap items-center gap-3"><button class="inline-flex min-h-10 items-center justify-center gap-2 rounded-md px-4 py-2.5 text-center text-sm font-semibold transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-200 disabled:cursor-not-allowed disabled:opacity-60 border border-brand-700 bg-brand-700 text-white   hover:bg-brand-800" type="submit">Simpan Perubahan</button><a class="inline-flex min-h-10 items-center justify-center gap-2 rounded-md px-4 py-2.5 text-center text-sm font-semibold transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-200 disabled:cursor-not-allowed disabled:opacity-60 border border-slate-200 bg-white text-slate-700 hover:border-brand-300 hover:bg-brand-50 hover:text-brand-800" href="{{ route('admin.mahasiswa.index') }}">Batal</a></div>
    </form>
        <!-- <div class="mt-6 flex flex-wrap items-center gap-3"> -->
        <form action="{{ route('admin.mahasiswa.reset-password', $mahasiswa->id_mhs) }}"
            method="POST"
           
            onsubmit="return confirm('Yakin ingin mereset password mahasiswa ini?');">
            @csrf
            @method('PUT')

            <button type="submit" class="inline-flex min-h-10 items-center justify-center gap-2 rounded-md px-4 py-2.5 text-center text-sm font-semibold transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-200 disabled:cursor-not-allowed disabled:opacity-60 border border-slate-200 bg-white text-slate-700 hover:border-brand-300 hover:bg-brand-50 hover:text-brand-800 min-h-9 px-3 py-1.5 text-xs">
                Reset Password
            </button>
        </form>
        <!-- </div> -->
    
</div>
@endsection
