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
<div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ([['Total Pengajuan',$totalProposal],['Menunggu Review',$butuhReview],['Siap Dijadwalkan',$perluJadwal],['Sudah Terjadwal',$terjadwal]] as $item)
        <div class="rounded-md border border-line bg-white p-4">
            <p class="text-sm font-medium text-muted">{{ $item[0] }}</p>
            <p class="mt-2 text-3xl font-semibold tabular-nums text-ink">{{ $item[1] }}</p>
        </div>
    @endforeach
</div>
<section class="rounded-md border border-line bg-white">
    <h2 class="border-b border-line px-4 py-3 text-base font-semibold text-ink">Akses Cepat</h2>
    <div class="divide-y divide-line">
        @foreach ([['Monitoring Pengajuan','Lihat progres dan status proposal','admin.monitoring.index'],['Dosen Pembimbing','Tentukan dan evaluasi beban dosen','admin.bimbingan.index'],['Kelola Pengguna','Atur data mahasiswa dan dosen','admin.mahasiswa.index'],['Penjadwalan Sempro','Tetapkan tanggal, waktu dan ruang','admin.jadwal.index']] as $item)
            <a href="{{ route($item[2]) }}" class="flex items-center justify-between gap-4 px-4 py-3 hover:bg-brand-50 focus-visible:outline-2 focus-visible:outline-brand-600">
                <div><h3 class="text-sm font-medium text-ink">{{ $item[0] }}</h3><p class="mt-1 text-xs text-muted">{{ $item[1] }}</p></div>
                <span class="shrink-0 text-sm font-medium text-brand-600">Buka</span>
            </a>
        @endforeach
    </div>
</section>
@endsection
