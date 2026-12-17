@extends('layouts.app')
@section('title', 'Ganti Dosen Pembimbing')
@section('page-title', 'Pergantian Dosen Pembimbing')
@section('page-subtitle', 'Ajukan alasan pergantian pembimbing dan pantau keputusan Prodi.')
@section('content')
<div class="max-w-[900px] space-y-6">
    <div class="rounded-md border border-slate-200 bg-white p-6 sm:p-7"><div class="mb-5 border-b border-slate-100 pb-5"><h3 class="text-lg font-semibold text-slate-900">Pembimbing saat ini</h3><p class="mt-1 text-sm text-slate-500">Informasi penugasan yang tercatat di SIPOLAR.</p></div><div class="grid gap-4 sm:grid-cols-2"><div class="rounded-md bg-slate-50 p-4"><p class="text-xs font-semibold text-slate-500">Nama mahasiswa</p><p class="mt-2 text-sm font-semibold text-slate-900">{{ $mahasiswa->nama }}</p><p class="mt-1 text-xs text-slate-500">{{ $mahasiswa->nim }}</p></div><div class="rounded-md bg-brand-50 p-4"><p class="text-xs font-semibold text-brand-600">Dosen pembimbing</p><p class="mt-2 text-sm font-semibold text-slate-900">{{ $bimbingan?->dosen?->nama ?? 'Belum ditetapkan' }}</p></div></div></div>
    @if($pengajuanMahasiswaAktif)
        <div class="flex items-start gap-4 rounded-md border border-amber-200 bg-amber-50 p-6"><div><h3 class="text-base font-semibold text-amber-900">Pengajuan sedang diproses</h3><p class="mt-2 text-sm leading-7 text-amber-800">Permohonan pergantian pembimbing telah diterima dan sedang ditinjau oleh Prodi. Anda dapat memantau riwayat di bawah.</p></div></div>
        @elseif($pengajuanAktif)
            <div class="rounded-md border border-slate-200 bg-white p-6 text-sm text-slate-600">
                Pengajuan pergantian belum tersedia saat ini. Silakan hubungi Prodi jika memerlukan bantuan.
            </div>
        @else
                <div class="rounded-md border border-slate-200 bg-white p-6 sm:p-7">
            <div class="mb-6 border-b border-slate-100 pb-5">
                <h3 class="text-lg font-semibold text-slate-900">Form pengajuan pergantian</h3>
                <p class="mt-1 text-sm text-slate-500">Tuliskan alasan secara jelas agar Prodi dapat melakukan peninjauan.</p>
            </div>
            @if($errors->any())<div class="mb-5 rounded-md border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800"><ul class="list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            <form method="POST" action="{{ route('mahasiswa.bimbingan-ganti.store') }}">@csrf
                <label for="alasan" class="mb-2 block text-xs font-semibold text-slate-600">Alasan pergantian <span data-required-star="true" class="text-rose-500">*</span></label><textarea id="alasan" name="alasan" required rows="6" maxlength="1000" placeholder="Jelaskan kendala bimbingan dan alasan pengajuan..." class="w-full rounded-md border border-slate-200 bg-white px-4 py-3 text-sm leading-7 text-slate-800 outline-none focus:border-brand-400 focus:ring-2 focus:ring-brand-100">{{ old('alasan') }}</textarea>
                <div class="mt-4 rounded-md border border-brand-100 bg-brand-50/75 p-4 text-xs leading-6 text-brand-800">Pengajuan ini tidak langsung mengganti dosen pembimbing. Perubahan hanya dapat dilakukan setelah Prodi memprosesnya.</div>
                <div class="mt-6 flex flex-wrap gap-3"><button type="submit" class="rounded-md bg-brand-700 px-5 py-3 text-xs font-semibold text-white transition hover:bg-brand-800">Kirim pengajuan</button><a href="{{ route('mahasiswa.dashboard') }}" class="rounded-md border border-slate-200 px-5 py-3 text-xs font-semibold text-slate-700 hover:bg-slate-50">Batal</a></div>
            </form>
        </div>
    @endif
    @if($riwayat->isNotEmpty())
        <div class="rounded-md border border-slate-200 bg-white p-6 sm:p-7"><div class="mb-5 border-b border-slate-100 pb-5"><h3 class="text-lg font-semibold text-slate-900">Riwayat pengajuan</h3><p class="mt-1 text-sm text-slate-500">Permohonan yang Anda ajukan beserta keputusan Prodi.</p></div><div class="space-y-4">
            @foreach($riwayat as $item)<div class="rounded-md border border-slate-100 bg-slate-50/50 p-5"><div class="flex flex-wrap items-center justify-between gap-3"><span class="text-xs font-semibold text-slate-600">{{ $item->created_at->format('d M Y, H:i') }}</span>@include('partials.status-badge',['status'=>$item->status])</div><div class="mt-4 grid gap-3 sm:grid-cols-2"><div><p class="text-xs text-slate-500">Dosen saat ini</p><p class="mt-1 text-sm font-semibold text-slate-800">{{ $item->dosenSaatIni?->nama ?? '-' }}</p></div>@if($item->status==='Disetujui')<div><p class="text-xs text-slate-500">Dosen baru</p><p class="mt-1 text-sm font-semibold text-slate-800">{{ $item->dosenBaru?->nama ?? '-' }}</p></div>@endif</div><div class="mt-4 border-t border-slate-100 pt-3"><p class="text-xs font-semibold text-slate-500">Alasan pengajuan</p><p class="mt-2 text-sm leading-6 text-slate-700">{{ $item->alasan }}</p></div>@if($item->catatan_prodi)<div class="mt-3 rounded-md bg-brand-50 p-4 text-xs leading-6 text-brand-800"><strong>Catatan Prodi:</strong> {{ $item->catatan_prodi }}</div>@endif</div>@endforeach
        </div></div>
    @endif
</div>
@endsection
