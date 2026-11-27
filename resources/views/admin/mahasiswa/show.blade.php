@extends('layouts.app')
@section('title','Detail Mahasiswa')
@section('page-title','Detail Mahasiswa')
@section('page-subtitle', 'Sistem Pengajuan Proposal SEMPRO')
@section('content')
<div class="max-w-[860px] rounded-[24px] border border-slate-200/80 bg-white p-5 shadow-[0_12px_38px_-26px_rgba(32,29,69,.32)] sm:p-7">
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 pb-5"><h3 class="text-lg font-extrabold tracking-tight text-slate-900">{{ $mahasiswa->nama }}</h3><span class="inline-flex w-fit shrink-0 items-center gap-1.5 rounded-full px-3 py-1.5 text-[11px] font-bold tracking-wide bg-sky-100 text-sky-700"><span class="inline-block size-1.5 shrink-0 rounded-full bg-current"></span>Mahasiswa</span></div>
        <div class="flex flex-col gap-1 border-b border-slate-100 py-3 last:border-b-0 sm:flex-row sm:items-start sm:justify-between sm:gap-6"><span class="text-xs font-semibold uppercase tracking-[.08em] text-slate-400 sm:w-2/5">NIM</span><span class="min-w-0 break-words text-sm font-semibold text-slate-800 sm:w-3/5 sm:text-right">{{ $mahasiswa->nim }}</span></div>
        <div class="flex flex-col gap-1 border-b border-slate-100 py-3 last:border-b-0 sm:flex-row sm:items-start sm:justify-between sm:gap-6"><span class="text-xs font-semibold uppercase tracking-[.08em] text-slate-400 sm:w-2/5">Username</span><span class="min-w-0 break-words text-sm font-semibold text-slate-800 sm:w-3/5 sm:text-right">{{ $mahasiswa->user->username }}</span></div>
        <div class="flex flex-col gap-2 border-b border-slate-100 py-4 sm:flex-row sm:items-center sm:justify-between">
    <span class="text-sm font-semibold uppercase tracking-wide text-slate-400">
        Tahun Masuk
    </span>
    <span class="text-base font-semibold text-slate-900">
        {{ $mahasiswa->tahun_masuk ?? 'Belum diisi' }}
    </span>
</div>

<div class="flex flex-col gap-2 border-b border-slate-100 py-4 sm:flex-row sm:items-center sm:justify-between">
    <span class="text-sm font-semibold uppercase tracking-wide text-slate-400">
        Tahun Ajaran Pengajuan
    </span>
    <span class="text-base font-semibold text-slate-900">
        {{ $proposalTerbaru?->tahun_ajaran_pengajuan ?? 'Belum tersedia' }}
    </span>
</div>

<div class="flex flex-col gap-2 border-b border-slate-100 py-4 sm:flex-row sm:items-center sm:justify-between">
    <span class="text-sm font-semibold uppercase tracking-wide text-slate-400">
        Semester Akademik
    </span>
    <span class="text-base font-semibold text-slate-900">
        {{ $proposalTerbaru?->semester_akademik_pengajuan ?? 'Belum tersedia' }}
    </span>
</div>



<div class="flex flex-col gap-2 border-b border-slate-100 py-4 sm:flex-row sm:items-center sm:justify-between">

    <span class="text-sm font-semibold uppercase tracking-wide text-slate-400">
        Semester Studi
    </span>

    <span class="text-base font-semibold text-slate-900">
        {{ $mahasiswa->semester_studi !== null
            ? 'Semester ' . $mahasiswa->semester_studi
            : 'Belum diisi' }}
    </span>

</div>


<div class="flex flex-col gap-2 border-b border-slate-100 py-4 sm:flex-row sm:items-center sm:justify-between">

    <span class="text-sm font-semibold uppercase tracking-wide text-slate-400">
        Program Studi
    </span>

    <span class="text-base font-semibold text-slate-900">
        {{ $mahasiswa->prodi?->nama_prodi ?? 'Belum ditetapkan' }}
    </span>

</div>


    <div class="mt-6 flex flex-wrap items-center gap-3"><a class="inline-flex min-h-10 items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-center text-sm font-semibold transition-all duration-200 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-violet-200 disabled:cursor-not-allowed disabled:opacity-60 border border-slate-200 bg-white text-slate-700 hover:border-violet-300 hover:bg-violet-50 hover:text-violet-800" href="{{ route('admin.mahasiswa.index') }}">← Kembali</a><a class="inline-flex min-h-10 items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-center text-sm font-semibold transition-all duration-200 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-violet-200 disabled:cursor-not-allowed disabled:opacity-60 border border-violet-700 bg-violet-700 text-white shadow-[0_6px_18px_-9px_rgba(109,40,217,.8)] hover:-translate-y-0.5 hover:bg-violet-800 active:translate-y-0" href="{{ route('admin.mahasiswa.edit', $mahasiswa->id_mhs) }}">Edit Data</a></div>
</div>
@endsection
