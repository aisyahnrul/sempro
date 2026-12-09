@extends('layouts.app')
@section('title','Komentar & Revisi')
@section('page-title','Komentar & Revisi')
@section('page-subtitle', 'Tinjau komentar pembimbing dan unggah hasil perbaikan.')
@section('content')
<div class="rounded-md border border-slate-200/80 bg-white p-5 sm:p-7">
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 pb-5"><div><h3 class="text-lg font-semibold tracking-tight text-slate-900">{{ $proposal->judul }}</h3><p class="text-sm leading-6 text-slate-500">Riwayat versi proposal dan komentar dosen tersimpan di bawah.</p></div>@include('partials.status-badge',['status'=>$proposal->status])</div>
</div>

<div class="rounded-md border border-slate-200/80 bg-white p-5 sm:p-7">
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 pb-5"><h3 class="text-lg font-semibold tracking-tight text-slate-900">Riwayat Proposal</h3><span class="text-slate-500">{{ $versiProposal->count() }} versi</span></div>

    @forelse ($versiProposal->sortByDesc('versi') as $versi)
        <div class="mb-4 rounded-md border border-slate-200 bg-white p-5 transition-colors hover:border-brand-200">
            <div class="mb-4 flex flex-wrap items-start justify-between gap-4">
                <div>
                    <div class="text-base font-semibold tracking-tight text-slate-900">Versi {{ $versi->versi }}</div>
                    <div class="text-slate-500">Diunggah {{ $versi->uploaded_at->format('d M Y, H:i') }}</div>
                </div>
                @if ($loop->first)<span class="inline-flex w-fit shrink-0 items-center gap-1.5 rounded-md px-3 py-1.5 text-xs font-semibold bg-brand-100 text-brand-700">Terbaru</span>@endif
            </div>

            <div class="flex flex-wrap items-center justify-between gap-4 rounded-md border border-slate-200 bg-slate-50 p-4">
                <div><div class="text-sm font-semibold text-slate-800">Proposal "{{ $proposal->judul }}" — Versi {{ $versi->versi }}</div><div class="text-slate-500">Berkas proposal</div></div>
                <a class="inline-flex min-h-10 items-center justify-center gap-2 rounded-md px-4 py-2.5 text-center text-sm font-semibold transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-200 disabled:cursor-not-allowed disabled:opacity-60 border border-slate-200 bg-white text-slate-700 hover:border-brand-300 hover:bg-brand-50 hover:text-brand-800 min-h-9 px-3 py-1.5 text-xs" href="{{ route('dokumen.preview',$versi->id_ver) }}" target="_blank">Lihat Proposal PDF</a>
            </div>

            @if ($versi->reviews->count())
                <div class="mt-4">
                    <div class="text-sm font-medium text-slate-600">Catatan Dosen</div>
                    @foreach ($versi->reviews as $review)
                        <div class="mt-3 rounded-md border-l-4 border-brand-400 bg-brand-50/70 p-4">
                            <div class="mb-1 text-xs font-semibold text-brand-800">{{ $review->dosen->nama ?? 'Dosen Pembimbing' }}</div>
                            <div class="text-sm leading-relaxed text-slate-700">{{ $review->komentar }}</div>
                            <div class="text-slate-500">{{ $review->created_at?->format('d M Y, H:i') }}</div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="mt-3 text-sm leading-6 text-slate-500">Belum ada komentar dari dosen untuk versi ini.</p>
            @endif
        </div>
    @empty
        <div class="rounded-md border border-dashed border-brand-200 bg-brand-50/50 px-6 py-12 text-center"><h4 class="text-base font-semibold text-slate-900">Belum ada versi proposal</h4><p class="text-sm leading-6 text-slate-500">Belum ada berkas proposal untuk ditampilkan.</p></div>
    @endforelse
</div>

@if ($proposal->status === 'Revisi')
    <div class="rounded-md border border-slate-200/80 bg-white p-5 sm:p-7">
        <div class="mb-6 flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 pb-5"><div><h3 class="text-lg font-semibold tracking-tight text-slate-900">Unggah Hasil Revisi</h3><p class="text-sm leading-6 text-slate-500">Berkas yang diunggah akan disimpan sebagai versi baru.</p></div></div>
        @if ($errors->any())<div class="mb-5 rounded-md border px-4 py-3 text-sm font-medium border-rose-200 bg-rose-50 text-rose-800"><ul class="list-disc space-y-1 pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form action="{{ route('mahasiswa.proposal.uploadRevisi') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-5 space-y-2"><label for="file_proposal" class="mb-1 block text-xs font-semibold text-slate-600">Berkas Revisi (PDF)</label><input type="file" id="file_proposal" name="file_proposal" accept="application/pdf,.pdf" required class="w-full rounded-md border border-slate-200 bg-white p-4 text-sm text-slate-600 file:mr-4 file:rounded-md file:border-0 file:bg-brand-700 file:px-5 file:py-2.5 file:text-xs file:font-semibold file:text-white hover:file:bg-brand-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-100"><div class="text-xs leading-relaxed text-slate-500">Format PDF, maksimal 10 MB.</div></div>
            <div class="mt-6 flex flex-wrap items-center gap-3"><button class="inline-flex min-h-10 items-center justify-center gap-2 rounded-md px-4 py-2.5 text-center text-sm font-semibold transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-200 disabled:cursor-not-allowed disabled:opacity-60 border border-brand-700 bg-brand-700 text-white hover:bg-brand-800" type="submit">Unggah Revisi</button></div>
        </form>
    </div>
@elseif ($proposal->status === 'Ditinjau Ulang')
    <div class="rounded-md border border-brand-100 bg-brand-50 p-4 text-sm leading-relaxed text-brand-900 sm:p-5"><p class="text-sm leading-6 text-slate-500"><b>Proposal hasil revisi sudah diunggah.</b></p><p class="text-xs leading-relaxed text-slate-500">Proposal sedang ditinjau kembali oleh dosen pembimbing.</p></div>
@elseif ($proposal->status === 'Disetujui' || $proposal->status === 'Terjadwal')
    <div class="rounded-md border border-brand-100 bg-brand-50 p-4 text-sm leading-relaxed text-brand-900 sm:p-5"><p class="text-sm leading-6 text-slate-500"><b>Proposal sudah disetujui.</b></p><p class="text-xs leading-relaxed text-slate-500">Riwayat revisi tetap tersedia untuk dilihat.</p></div>
@endif

<div class="mt-6 flex flex-wrap items-center gap-3"><a class="inline-flex min-h-10 items-center justify-center gap-2 rounded-md px-4 py-2.5 text-center text-sm font-semibold transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-200 disabled:cursor-not-allowed disabled:opacity-60 text-brand-700 hover:bg-brand-50" href="{{ route('mahasiswa.proposal.index') }}">← Kembali ke Status Pengajuan</a></div>
@endsection
