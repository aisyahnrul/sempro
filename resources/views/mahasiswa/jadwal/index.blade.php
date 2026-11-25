@extends('layouts.app')
@section('title','Jadwal Sempro')
@section('page-title','Jadwal Sempro')
@section('page-subtitle', 'Informasi tanggal, waktu, dan ruang seminar proposal.')
@section('content')
@if (!$proposal)
    <div class="rounded-[24px] border border-slate-200/80 bg-white p-5 shadow-[0_12px_38px_-26px_rgba(32,29,69,.32)] sm:p-7 rounded-2xl border border-dashed border-violet-200 bg-violet-50/50 px-6 py-12 text-center"><h3 class="text-lg font-extrabold tracking-tight text-slate-900">Belum ada proposal</h3><p class="text-sm leading-6 text-slate-500">Jadwal sempro akan tersedia setelah proposal diajukan dan disetujui.</p></div>
@elseif (!$proposal->jadwal)
    <div class="rounded-[24px] border border-slate-200/80 bg-white p-5 shadow-[0_12px_38px_-26px_rgba(32,29,69,.32)] sm:p-7 rounded-2xl border border-dashed border-violet-200 bg-violet-50/50 px-6 py-12 text-center"><h3 class="text-lg font-extrabold tracking-tight text-slate-900">Belum ada jadwal sempro</h3><p class="text-sm leading-6 text-slate-500">Proposal Anda belum memiliki jadwal seminar proposal.</p><div class="mt-6 flex flex-wrap items-center gap-3"><a class="inline-flex min-h-10 items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-center text-sm font-semibold transition-all duration-200 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-violet-200 disabled:cursor-not-allowed disabled:opacity-60 border border-slate-200 bg-white text-slate-700 hover:border-violet-300 hover:bg-violet-50 hover:text-violet-800" href="{{ route('mahasiswa.proposal.index') }}">Lihat Status Pengajuan</a></div></div>
@else
    <div class="rounded-[24px] border border-slate-200/80 bg-white p-5 shadow-[0_12px_38px_-26px_rgba(32,29,69,.32)] sm:p-7">
        <div class="mb-6 flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 pb-5"><div><h3 class="text-lg font-extrabold tracking-tight text-slate-900">{{ $proposal->judul }}</h3><p class="text-sm leading-6 text-slate-500">Seminar proposal Anda telah dijadwalkan.</p></div>@include('partials.status-badge',['status'=>$proposal->status])</div>
        <div class="grid grid-cols-1 gap-x-7 md:grid-cols-3">
            <div class="flex flex-col gap-1 border-b border-slate-100 py-3 last:border-b-0 sm:flex-row sm:items-start sm:justify-between sm:gap-6"><span class="text-xs font-semibold uppercase tracking-[.08em] text-slate-400 sm:w-2/5">Tanggal</span><span class="min-w-0 break-words text-sm font-semibold text-slate-800 sm:w-3/5 sm:text-right">{{ $proposal->jadwal->tanggal?->format('d F Y') }}</span></div>
            <div class="flex flex-col gap-1 border-b border-slate-100 py-3 last:border-b-0 sm:flex-row sm:items-start sm:justify-between sm:gap-6"><span class="text-xs font-semibold uppercase tracking-[.08em] text-slate-400 sm:w-2/5">Waktu</span><span class="min-w-0 break-words text-sm font-semibold text-slate-800 sm:w-3/5 sm:text-right">{{ substr($proposal->jadwal->waktu, 0, 5) }}</span></div>
            <div class="flex flex-col gap-1 border-b border-slate-100 py-3 last:border-b-0 sm:flex-row sm:items-start sm:justify-between sm:gap-6"><span class="text-xs font-semibold uppercase tracking-[.08em] text-slate-400 sm:w-2/5">Ruang</span><span class="min-w-0 break-words text-sm font-semibold text-slate-800 sm:w-3/5 sm:text-right">{{ $proposal->jadwal->ruang }}</span></div>
        </div>
    </div>
@endif
@endsection
