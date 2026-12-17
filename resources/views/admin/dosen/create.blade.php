@extends('layouts.app')
@section('title','Tambah Dosen')
@section('page-title','Tambah Dosen')
@section('page-subtitle', 'Sistem Pengajuan Proposal SEMPRO')
@section('content')
<div class="max-w-[860px] rounded-md border border-slate-200/80 bg-white p-5 sm:p-7">
    @if ($errors->any())
        <div class="mb-5 rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">
            <ul class="list-disc space-y-1 pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.dosen.store') }}" method="POST">
        @csrf

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div class="space-y-2">
                <label for="nama" class="block text-xs font-medium text-slate-600">Nama</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required
                    class="w-full rounded-md border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-brand-400 focus:ring-2 focus:ring-brand-100 disabled:bg-slate-100">
            </div>
            <div class="space-y-2">
                <label for="nip" class="block text-xs font-medium text-slate-600">NIP</label>
                <input type="text" id="nip" name="nip" value="{{ old('nip') }}" required
                    class="w-full rounded-md border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-brand-400 focus:ring-2 focus:ring-brand-100 disabled:bg-slate-100">
            </div>
        </div>

        <div class="mt-5 space-y-2">
            <label for="max_bimbingan" class="block text-xs font-medium text-slate-600">Maksimal Bimbingan</label>
            <input type="number" id="max_bimbingan" name="max_bimbingan"
                value="{{ old('max_bimbingan', 4) }}" min="1" required
                class="w-full rounded-md border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-brand-400 focus:ring-2 focus:ring-brand-100 disabled:bg-slate-100">
        </div>

        <div class="mt-5 space-y-2">
            <label for="id_prodi" class="block text-sm font-medium text-slate-700">Program Studi</label>
            <select name="id_prodi" id="id_prodi" required
                class="w-full rounded-md border border-slate-200 bg-white px-4 py-3 text-sm focus:border-brand-500 focus:ring-brand-200">
                <option value="">Pilih Program Studi</option>
                @foreach($prodi as $prodi)
                    <option value="{{ $prodi->id_prodi }}" @selected(old('id_prodi') == $prodi->id_prodi)>
                        {{ $prodi->nama_prodi }}
                    </option>
                @endforeach
            </select>
            @error('id_prodi')
                <p class="text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mt-5 rounded-md border border-brand-100 bg-brand-50 p-4 text-xs leading-6 text-slate-600">
            <strong class="text-brand-800">Informasi akun:</strong>
            Kredensial awal disiapkan oleh Prodi. Demi keamanan, minta pengguna mengubah password setelah login pertama.
        </div>

        <div class="mt-6 flex flex-wrap items-center gap-3">
            <button type="submit"
                class="inline-flex min-h-10 items-center justify-center rounded-md border border-brand-700 bg-brand-700 px-4 py-2.5 text-center text-sm font-semibold text-white transition-colors hover:bg-brand-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-200 disabled:cursor-not-allowed disabled:opacity-60">
                Simpan Dosen
            </button>
            <a href="{{ route('admin.dosen.index') }}"
                class="inline-flex min-h-10 items-center justify-center rounded-md border border-slate-200 bg-white px-4 py-2.5 text-center text-sm font-semibold text-slate-700 transition-colors hover:border-brand-300 hover:bg-brand-50 hover:text-brand-800">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
