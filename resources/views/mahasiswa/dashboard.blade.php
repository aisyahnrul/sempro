@extends('layouts.app')
@section('title','Dashboard Mahasiswa')
@section('page-title','Dashboard Mahasiswa')
@section('page-subtitle','Pantau status proposal dan informasi bimbingan.')
@section('content')
@php
    $mhs = auth()->user()->mahasiswa;
    $proposal = $mhs?->proposal?->first();
    $pembimbing = $mhs?->bimbingan?->first()?->dosen;
    $next = !$proposal ? ['Belum mengajukan proposal','Siapkan judul dan berkas PDF untuk memulai.','mahasiswa.proposal.create','Ajukan sekarang']
        : ($proposal->status === 'Revisi' ? ['Ada revisi dari dosen','Baca catatan dan unggah proposal versi terbaru.','mahasiswa.proposal.revisi','Lihat revisi']
        : ($proposal->status === 'Disetujui' ? ['Proposal telah disetujui','Pantau jadwal yang akan ditetapkan Prodi.','mahasiswa.jadwal.index','Lihat jadwal']
        : ($proposal->status === 'Terjadwal' ? ['Jadwal sempro tersedia','Lihat tanggal, waktu, dan ruang seminar.','mahasiswa.jadwal.index','Buka jadwal']
        : ['Proposal sedang diproses','Pantau perkembangan dan catatan pembimbing.','mahasiswa.proposal.index','Lihat status'])));
@endphp
<p class="text-sm text-slate-600">Selamat datang, <span class="font-semibold text-slate-800">{{ explode(' ',trim($mhs?->nama ?? 'Mahasiswa'))[0] }}</span>.</p>
<div class="grid gap-5 lg:grid-cols-[1fr_.75fr]">
    <div class="rounded-md border border-slate-200 bg-white p-6 sm:p-7"><div class="mb-4 border-b border-slate-100 pb-3"><h3 class="text-lg font-semibold text-slate-900">Langkah berikutnya</h3></div><h4 class="text-xl font-semibold text-brand-900">{{ $next[0] }}</h4><p class="mt-2 text-sm leading-7 text-slate-500">{{ $next[1] }}</p>@if($proposal)<div class="mt-5">@include('partials.status-badge',['status'=>$proposal->status])</div>@endif<a href="{{ route($next[2]) }}" class="mt-5 inline-flex items-center gap-2 rounded-md bg-brand-700 px-5 py-3 text-xs font-semibold text-white transition hover:bg-brand-800">{{ $next[3] }}</a></div>
    <div class="rounded-md border border-slate-200 bg-white p-6 sm:p-7"><h3 class="text-lg font-semibold text-slate-900">Dosen pembimbing</h3><div class="mt-6 flex items-center gap-3"><div><p class="font-semibold text-slate-900">{{ $pembimbing?->nama ?? 'Belum ditentukan' }}</p><p class="mt-1 text-xs text-slate-500">{{ $pembimbing ? 'NIP '.$pembimbing->nip : 'Menunggu penetapan prodi' }}</p></div></div></div>
</div>
<div class="grid gap-4 md:grid-cols-3">
    @foreach ([['01','Status Pengajuan','Lihat progres proposal dan status terbarunya.','mahasiswa.proposal.index'],['02','Komentar & Revisi','Tinjau catatan dosen dan versi revisi.','mahasiswa.proposal.revisi'],['03','Jadwal Sempro','Akses informasi pelaksanaan seminar.','mahasiswa.jadwal.index']] as $card)
        <a href="{{ route($card[3]) }}" class="group rounded-md border border-slate-200 bg-white p-6 transition hover:border-brand-200"><h3 class="text-base font-semibold text-slate-900">{{ $card[1] }}</h3><p class="mt-2 text-xs leading-6 text-slate-500">{{ $card[2] }}</p></a>
    @endforeach
</div>
@endsection
