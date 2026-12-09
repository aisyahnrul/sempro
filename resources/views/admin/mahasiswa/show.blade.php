@extends('layouts.app')
@section('title','Detail Mahasiswa')
@section('page-title','Detail Mahasiswa')
@section('page-subtitle', 'Sistem Pengajuan Proposal SEMPRO')
@section('content')
<div class="max-w-[860px] rounded-md border border-slate-200/80 bg-white p-5  sm:p-7">
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 pb-5"><h3 class="text-lg font-semibold tracking-tight text-slate-900">{{ $mahasiswa->nama }}</h3><span class="inline-flex w-fit shrink-0 items-center gap-1.5 rounded-full px-3 py-1.5 text-[11px] font-medium  bg-sky-100 text-sky-700"><span class="inline-block size-1.5 shrink-0 rounded-full bg-current"></span>Mahasiswa</span></div>
        <div class="flex flex-col gap-1 border-b border-slate-100 py-3 last:border-b-0 sm:flex-row sm:items-start sm:justify-between sm:gap-6"><span class="text-xs font-semibold   text-slate-400 sm:w-2/5">NIM</span><span class="min-w-0 break-words text-sm font-semibold text-slate-800 sm:w-3/5 sm:text-right">{{ $mahasiswa->nim }}</span></div>
        <div class="flex flex-col gap-1 border-b border-slate-100 py-3 last:border-b-0 sm:flex-row sm:items-start sm:justify-between sm:gap-6"><span class="text-xs font-semibold   text-slate-400 sm:w-2/5">Username</span><span class="min-w-0 break-words text-sm font-semibold text-slate-800 sm:w-3/5 sm:text-right">{{ $mahasiswa->user->username }}</span></div>
        <div class="flex flex-col gap-2 border-b border-slate-100 py-4 sm:flex-row sm:items-center sm:justify-between">
    <span class="text-sm font-semibold   text-slate-400">
        Tahun Masuk
    </span>
    <span class="text-base font-semibold text-slate-900">
        {{ $mahasiswa->tahun_masuk ?? 'Belum diisi' }}
    </span>
</div>

<div class="flex flex-col gap-2 border-b border-slate-100 py-4 sm:flex-row sm:items-center sm:justify-between">
    <span class="text-sm font-semibold   text-slate-400">
        Tahun Ajaran Pengajuan
    </span>
    <span class="text-base font-semibold text-slate-900">
        {{ $proposalTerbaru?->tahun_ajaran_pengajuan ?? 'Belum tersedia' }}
    </span>
</div>

<div class="flex flex-col gap-2 border-b border-slate-100 py-4 sm:flex-row sm:items-center sm:justify-between">
    <span class="text-sm font-semibold   text-slate-400">
        Semester Akademik
    </span>
    <span class="text-base font-semibold text-slate-900">
        {{ $proposalTerbaru?->semester_akademik_pengajuan ?? 'Belum tersedia' }}
    </span>
</div>



<div class="flex flex-col gap-2 border-b border-slate-100 py-4 sm:flex-row sm:items-center sm:justify-between">

    <span class="text-sm font-semibold   text-slate-400">
        Semester Studi
    </span>

    <span class="text-base font-semibold text-slate-900">
        {{ $mahasiswa->semester_studi !== null
            ? 'Semester ' . $mahasiswa->semester_studi
            : 'Belum diisi' }}
    </span>

</div>


<div class="flex flex-col gap-2 border-b border-slate-100 py-4 sm:flex-row sm:items-center sm:justify-between">

    <span class="text-sm font-semibold   text-slate-400">
        Program Studi
    </span>

    <span class="text-base font-semibold text-slate-900">
        {{ $mahasiswa->prodi?->nama_prodi ?? 'Belum ditetapkan' }}
    </span>

</div>


    <div class="mt-6 flex flex-wrap items-center gap-3"><a class="inline-flex min-h-10 items-center justify-center gap-2 rounded-md px-4 py-2.5 text-center text-sm font-semibold transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-200 disabled:cursor-not-allowed disabled:opacity-60 border border-slate-200 bg-white text-slate-700 hover:border-brand-300 hover:bg-brand-50 hover:text-brand-800" href="{{ route('admin.mahasiswa.index') }}">← Kembali</a><a class="inline-flex min-h-10 items-center justify-center gap-2 rounded-md px-4 py-2.5 text-center text-sm font-semibold transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-200 disabled:cursor-not-allowed disabled:opacity-60 border border-brand-700 bg-brand-700 text-white   hover:bg-brand-800" href="{{ route('admin.mahasiswa.edit', $mahasiswa->id_mhs) }}">Edit Data</a></div>
</div>
@endsection
