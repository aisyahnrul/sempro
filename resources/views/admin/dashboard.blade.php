@extends('layouts.app')
@section('title', 'Dashboard Prodi')
@section('page-title', 'Dashboard Prodi')
@section('page-subtitle', 'Ringkasan aktivitas pengajuan dan pengelolaan seminar proposal.')
@section('content')
@php
    // Query ringan untuk dashboard versi view-only. Idealnya kelak dipindahkan ke DashboardController.
    $totalProposal = \App\Models\Proposal::query()->count();
    $butuhReview = \App\Models\Proposal::query()->whereIn('status', ['Diajukan','Ditinjau Ulang'])->count();
    $perluJadwal = \App\Models\Proposal::query()->where('status', 'Disetujui')->count();
    $terjadwal = \App\Models\Proposal::query()->where('status', 'Terjadwal')->count();
@endphp
<div class="relative overflow-hidden rounded-[28px] bg-[#302258] p-7 text-white shadow-[0_22px_65px_-35px_rgba(40,20,100,.75)] sm:p-9">
    <div class="pointer-events-none absolute -right-20 -top-36 size-80 rounded-full border-[55px] border-white/5"></div><div class="pointer-events-none absolute right-14 bottom-[-170px] size-[340px] rounded-full bg-violet-500/25 blur-[55px]"></div>
    <div class="relative flex flex-wrap items-center justify-between gap-6"><div class="max-w-2xl"><span class="rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-[10px] font-bold uppercase tracking-[.2em] text-violet-100">Ruang kerja prodi</span><h2 class="mt-5 text-2xl font-extrabold tracking-tight sm:text-3xl">Selamat datang di SIPOLAR <span class="text-[#BDB0F3]">✳</span></h2><p class="mt-3 max-w-xl text-sm leading-7 text-violet-100/75">Pantau setiap pengajuan, tetapkan dosen pembimbing, dan susun jadwal seminar dalam satu ruang kerja.</p></div><a href="{{ route('admin.monitoring.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 text-xs font-extrabold text-violet-900 transition hover:-translate-y-0.5 hover:bg-violet-50">Buka monitoring <span>↗</span></a></div>
</div>
<div class="grid grid-cols-2 gap-4 xl:grid-cols-4">
    @foreach ([['Total Pengajuan',$totalProposal,'border-violet-200','bg-violet-100 text-violet-800','01'],['Menunggu Review',$butuhReview,'border-sky-200','bg-sky-100 text-sky-800','02'],['Siap Dijadwalkan',$perluJadwal,'border-amber-200','bg-amber-100 text-amber-800','03'],['Sudah Terjadwal',$terjadwal,'border-emerald-200','bg-emerald-100 text-emerald-800','04']] as $item)
        <div class="group rounded-[22px] border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:border-violet-200 hover:shadow-lg sm:p-6"><div class="flex items-start justify-between gap-2"><span class="max-w-28 text-xs font-bold leading-5 text-slate-500">{{ $item[0] }}</span><span class="flex size-8 items-center justify-center rounded-xl text-[10px] font-extrabold {{ $item[3] }}">{{ $item[4] }}</span></div><div class="mt-5 text-3xl font-extrabold tracking-tight text-slate-900">{{ $item[1] }}</div><div class="mt-3 h-1 w-full rounded-full {{ $item[2] }} bg-slate-100"><div class="h-1 w-2/5 rounded-full bg-violet-400"></div></div></div>
    @endforeach
</div>
<div class="grid gap-5 lg:grid-cols-[1.3fr_.7fr]">
    <div class="rounded-[24px] border border-slate-200 bg-white p-6 shadow-sm sm:p-7"><div class="mb-6 flex items-center justify-between gap-3"><div><h3 class="text-lg font-extrabold text-slate-900">Akses cepat</h3><p class="mt-1 text-xs text-slate-500">Aktivitas penting yang dapat langsung Anda kelola.</p></div><span class="rounded-lg bg-violet-50 px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider text-violet-700">WORKSPACE</span></div><div class="grid gap-3 sm:grid-cols-2">
        @foreach ([['Monitoring Pengajuan','Lihat progres dan status proposal','admin.monitoring.index','01'],['Dosen Pembimbing','Tentukan dan evaluasi beban dosen','admin.bimbingan.index','02'],['Kelola Pengguna','Atur data mahasiswa dan dosen','admin.mahasiswa.index','03'],['Penjadwalan Sempro','Tetapkan tanggal, waktu dan ruang','admin.jadwal.index','04']] as $item)
            <a href="{{ route($item[2]) }}" class="group flex items-start justify-between gap-2 rounded-2xl border border-slate-100 bg-slate-50/70 p-4 transition hover:border-violet-200 hover:bg-violet-50"><div><span class="text-[10px] font-extrabold tracking-wide text-violet-500">{{ $item[3] }} / AKTIVITAS</span><h4 class="mt-2 text-sm font-extrabold text-slate-900">{{ $item[0] }}</h4><p class="mt-1.5 text-xs leading-5 text-slate-500">{{ $item[1] }}</p></div><span class="text-lg text-violet-500 transition group-hover:translate-x-1">↗</span></a>
        @endforeach
    </div></div>
    <div class="rounded-[24px] border border-violet-100 bg-gradient-to-br from-violet-100 via-white to-[#F6F4FF] p-6 sm:p-7"><div class="mb-5 flex size-12 items-center justify-center rounded-2xl bg-violet-700 text-2xl text-white">✦</div><h3 class="text-lg font-extrabold tracking-tight text-[#302258]">Alur yang terpantau</h3><p class="mt-2 text-xs leading-6 text-slate-600">Setiap pengajuan bergerak melalui tahapan yang dapat dipantau prodi.</p><div class="mt-7 space-y-4">@foreach(['Penetapan pembimbing','Pengajuan & review','Revisi dan persetujuan','Penjadwalan sempro'] as $index => $step)<div class="flex items-center gap-3"><span class="flex size-7 shrink-0 items-center justify-center rounded-full border border-violet-200 bg-white text-[10px] font-extrabold text-violet-700">{{ $index+1 }}</span><span class="text-xs font-semibold text-slate-700">{{ $step }}</span></div>@endforeach</div></div>
</div>
@endsection
