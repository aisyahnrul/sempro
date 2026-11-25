@extends('layouts.app')
@section('title','Dashboard Mahasiswa')
@section('page-title','Dashboard Mahasiswa')
@section('page-subtitle','Pantau perjalanan proposal dan tugas yang perlu kamu selesaikan.')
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
<div class="relative overflow-hidden rounded-[28px] bg-[#302258] p-7 text-white sm:p-9"><div class="pointer-events-none absolute -right-12 -top-24 size-80 rounded-full border-[50px] border-white/5"></div><div class="relative max-w-3xl"><span class="text-xs font-extrabold uppercase tracking-[.18em] text-violet-200">Halo, {{ explode(' ',trim($mhs?->nama ?? 'Mahasiswa'))[0] }} 👋</span><h2 class="mt-3 text-2xl font-extrabold tracking-tight sm:text-3xl">Perjalanan sempromu, lebih mudah dipantau.</h2><p class="mt-3 max-w-xl text-sm leading-7 text-violet-100/75">Kelola proposal, baca komentar dosen, dan tetap tahu langkah berikutnya.</p></div></div>
<div class="grid gap-5 lg:grid-cols-[1fr_.75fr]">
    <div class="rounded-[24px] border border-slate-200 bg-white p-6 sm:p-7"><div class="mb-6 flex items-center justify-between gap-3"><h3 class="text-lg font-extrabold text-slate-900">Langkah berikutnya</h3><span class="rounded-full bg-violet-100 px-3 py-1 text-[10px] font-extrabold text-violet-700">PRIORITAS</span></div><h4 class="text-xl font-extrabold text-[#302258]">{{ $next[0] }}</h4><p class="mt-2 text-sm leading-7 text-slate-500">{{ $next[1] }}</p>@if($proposal)<div class="mt-5">@include('partials.status-badge',['status'=>$proposal->status])</div>@endif<a href="{{ route($next[2]) }}" class="mt-7 inline-flex items-center gap-2 rounded-xl bg-violet-700 px-5 py-3 text-xs font-extrabold text-white transition hover:bg-violet-800">{{ $next[3] }} <span>→</span></a></div>
    <div class="rounded-[24px] border border-violet-100 bg-gradient-to-br from-violet-50 to-white p-6 sm:p-7"><span class="text-[10px] font-extrabold uppercase tracking-[.17em] text-violet-600">Informasi bimbingan</span><h3 class="mt-3 text-lg font-extrabold text-[#302258]">Dosen pembimbing</h3><div class="mt-6 flex items-center gap-3"><span class="flex size-12 shrink-0 items-center justify-center rounded-2xl bg-white text-lg font-extrabold text-violet-700 shadow-sm">{{ mb_strtoupper(mb_substr($pembimbing?->nama ?? 'D',0,1)) }}</span><div><p class="font-bold text-slate-900">{{ $pembimbing?->nama ?? 'Belum ditentukan' }}</p><p class="mt-1 text-xs text-slate-500">{{ $pembimbing ? 'NIP '.$pembimbing->nip : 'Menunggu penetapan prodi' }}</p></div></div></div>
</div>
<div class="grid gap-4 md:grid-cols-3">
    @foreach ([['01','Status Pengajuan','Lihat progres proposal dan status terbarunya.','mahasiswa.proposal.index'],['02','Komentar & Revisi','Tinjau catatan dosen dan versi revisi.','mahasiswa.proposal.revisi'],['03','Jadwal Sempro','Akses informasi pelaksanaan seminar.','mahasiswa.jadwal.index']] as $card)
        <a href="{{ route($card[3]) }}" class="group rounded-[23px] border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:border-violet-200 hover:shadow-xl"><span class="text-xs font-extrabold tracking-widest text-violet-500">{{ $card[0] }} / SIPOLAR</span><h3 class="mt-9 text-base font-extrabold text-slate-900">{{ $card[1] }}</h3><p class="mt-2 text-xs leading-6 text-slate-500">{{ $card[2] }}</p><span class="mt-6 inline-block text-xl text-violet-700 transition group-hover:translate-x-1">↗</span></a>
    @endforeach
</div>
@endsection
