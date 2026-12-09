@extends('layouts.app')
@section('title','Jadwal Sempro')
@section('page-title','Jadwal Sempro')
@section('page-subtitle', 'Informasi tanggal, waktu, dan ruang seminar proposal.')
@section('content')
@if (!$proposal)
    <div class="rounded-md border border-dashed border-slate-200 bg-white px-6 py-10 text-center"><h3 class="text-lg font-semibold tracking-tight text-slate-900">Belum ada proposal</h3><p class="text-sm leading-6 text-slate-500">Jadwal sempro akan tersedia setelah proposal diajukan dan disetujui.</p></div>
@elseif (!$proposal->jadwal)
    <div class="rounded-md border border-dashed border-slate-200 bg-white px-6 py-10 text-center"><h3 class="text-lg font-semibold tracking-tight text-slate-900">Belum ada jadwal sempro</h3><p class="text-sm leading-6 text-slate-500">Proposal Anda belum memiliki jadwal seminar proposal.</p><div class="mt-5 flex flex-wrap items-center justify-center gap-3"><a class="inline-flex min-h-10 items-center justify-center gap-2 rounded-md px-4 py-2.5 text-center text-sm font-semibold transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-200 disabled:cursor-not-allowed disabled:opacity-60 border border-slate-200 bg-white text-slate-700 hover:border-brand-300 hover:bg-brand-50 hover:text-brand-800" href="{{ route('mahasiswa.proposal.index') }}">Lihat Status Pengajuan</a></div></div>
@else
    <div class="rounded-md border border-slate-200/80 bg-white p-5 sm:p-7">
        <div class="mb-6 flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 pb-5"><div><h3 class="text-lg font-semibold tracking-tight text-slate-900">{{ $proposal->judul }}</h3><p class="text-sm leading-6 text-slate-500">Seminar proposal Anda telah dijadwalkan.</p></div>@include('partials.status-badge',['status'=>$proposal->status])</div>
        <div class="max-w-2xl divide-y divide-slate-100">
            <div class="flex flex-col gap-1 py-3 sm:flex-row sm:items-start sm:justify-between sm:gap-6"><span class="text-xs font-semibold text-slate-600 sm:w-2/5">Tanggal</span><span class="min-w-0 break-words text-sm font-semibold text-slate-800 sm:w-3/5 sm:text-right">{{ $proposal->jadwal->tanggal?->format('d F Y') }}</span></div>
            <div class="flex flex-col gap-1 py-3 sm:flex-row sm:items-start sm:justify-between sm:gap-6"><span class="text-xs font-semibold text-slate-600 sm:w-2/5">Waktu</span><span class="min-w-0 break-words text-sm font-semibold text-slate-800 sm:w-3/5 sm:text-right">{{ substr($proposal->jadwal->waktu, 0, 5) }}</span></div>
            <div class="flex flex-col gap-1 py-3 sm:flex-row sm:items-start sm:justify-between sm:gap-6"><span class="text-xs font-semibold text-slate-600 sm:w-2/5">Ruang</span><span class="min-w-0 break-words text-sm font-semibold text-slate-800 sm:w-3/5 sm:text-right">{{ $proposal->jadwal->ruang }}</span></div>
        </div>
    </div>
@endif
@endsection
