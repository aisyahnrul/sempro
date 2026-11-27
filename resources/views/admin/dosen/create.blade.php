@extends('layouts.app')
@section('title','Tambah Dosen')
@section('page-title','Tambah Dosen')
@section('page-subtitle', 'Sistem Pengajuan Proposal SEMPRO')
@section('content')
<div class="max-w-[860px] rounded-[24px] border border-slate-200/80 bg-white p-5 shadow-[0_12px_38px_-26px_rgba(32,29,69,.32)] sm:p-7">
    @if ($errors->any())
        <div class="mb-5 rounded-2xl border px-4 py-3 text-sm font-medium border-rose-200 bg-rose-50 text-rose-800"><ul class="list-disc space-y-1 pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    <form action="{{ route('admin.dosen.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div class="mb-5 space-y-2"><label for="nama" class="mb-1 block text-xs font-bold uppercase tracking-[.09em] text-slate-600">Nama</label><input type="text" id="nama" name="nama" value="{{ old('nama') }}" required class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-violet-400 focus:ring-4 focus:ring-violet-100 disabled:bg-slate-100"></div>
            <div class="mb-5 space-y-2"><label for="nip" class="mb-1 block text-xs font-bold uppercase tracking-[.09em] text-slate-600">NIP</label><input type="text" id="nip" name="nip" value="{{ old('nip') }}" required class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-violet-400 focus:ring-4 focus:ring-violet-100 disabled:bg-slate-100"></div>
        </div>
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div class="rounded-2xl border border-violet-100 bg-violet-50 p-4 text-xs leading-6 text-slate-600"><strong class="text-violet-800">Informasi akun:</strong> Kredensial awal disiapkan oleh Prodi. Demi keamanan, minta pengguna mengubah password setelah login pertama.</div>
        </div>
        <div class="mb-5 space-y-2"><label for="max_bimbingan" class="mb-1 block text-xs font-bold uppercase tracking-[.09em] text-slate-600">Maksimal Bimbingan</label><input type="number" id="max_bimbingan" name="max_bimbingan" value="{{ old('max_bimbingan', 4) }}" min="1" required class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-violet-400 focus:ring-4 focus:ring-violet-100 disabled:bg-slate-100"></div>
        <div class="mt-6 flex flex-wrap items-center gap-3"><button class="inline-flex min-h-10 items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-center text-sm font-semibold transition-all duration-200 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-violet-200 disabled:cursor-not-allowed disabled:opacity-60 border border-violet-700 bg-violet-700 text-white shadow-[0_6px_18px_-9px_rgba(109,40,217,.8)] hover:-translate-y-0.5 hover:bg-violet-800 active:translate-y-0" type="submit">Simpan Dosen</button><a class="inline-flex min-h-10 items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-center text-sm font-semibold transition-all duration-200 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-violet-200 disabled:cursor-not-allowed disabled:opacity-60 border border-slate-200 bg-white text-slate-700 hover:border-violet-300 hover:bg-violet-50 hover:text-violet-800" href="{{ route('admin.dosen.index') }}">Batal</a></div>
        <div>
            <label for="id_prodi"
                class="block text-sm font-bold text-slate-700">
                Program Studi
            </label>

            <select name="id_prodi"
                    id="id_prodi"
                    required
                    class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm focus:border-violet-500 focus:ring-violet-200">

                <option value="">Pilih Program Studi</option>

                @foreach($prodi as $prodi)
                    <option value="{{ $prodi->id_prodi }}"
                        @selected(old('id_prodi') == $prodi->id_prodi)>
                        {{ $prodi->nama_prodi }}
                    </option>
                @endforeach
            </select>

            @error('id_prodi')
                <p class="mt-2 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

    </form>
</div>
@endsection
