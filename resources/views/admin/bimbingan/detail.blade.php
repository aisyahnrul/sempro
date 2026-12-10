@extends('layouts.app')
@section('title','Detail Mahasiswa')
@section('page-title','Penetapan Pembimbing')
@section('page-subtitle','Lihat informasi mahasiswa dan kelola dosen pembimbingnya.')
@section('content')
<div class="max-w-[860px] space-y-5">
    <div class="rounded-md border border-slate-200 bg-white p-6  sm:p-7"><div class="mb-5 flex items-center justify-between gap-3 border-b border-slate-100 pb-5"><h3 class="text-lg font-semibold text-slate-900">Informasi mahasiswa</h3><span class="rounded-full bg-brand-100 px-3 py-1.5 text-[11px] font-medium text-brand-700">Mahasiswa</span></div>
        <div class="grid gap-4 sm:grid-cols-2"><div class="rounded-md bg-slate-50 p-4"><p class="text-[10px] font-medium   text-slate-400">Nama</p><p class="mt-2 text-sm font-semibold text-slate-900">{{ $mahasiswa->nama }}</p></div><div class="rounded-md bg-slate-50 p-4"><p class="text-[10px] font-medium   text-slate-400">NIM</p><p class="mt-2 text-sm font-semibold text-slate-900">{{ $mahasiswa->nim }}</p></div></div>
    </div>
    <div class="rounded-md border border-slate-200 bg-white p-6  sm:p-7"><div class="mb-6 border-b border-slate-100 pb-5"><h3 class="text-lg font-semibold text-slate-900">Dosen pembimbing</h3><p class="mt-1 text-sm text-slate-500">Penugasan utama mahasiswa dalam proses pengajuan proposal.</p></div>
        @if($mahasiswa->bimbingan->isNotEmpty())
            @php $bimbingan=$mahasiswa->bimbingan->first(); @endphp
            <div class="flex flex-wrap items-center gap-4 rounded-md border border-emerald-100 bg-emerald-50/70 p-5"><span class="flex size-12 items-center justify-center rounded-md bg-white text-lg font-semibold text-emerald-700">{{ mb_strtoupper(mb_substr($bimbingan->dosen->nama,0,1)) }}</span><div><p class="text-[10px] font-medium   text-emerald-700">Pembimbing aktif</p><h4 class="mt-1 text-sm font-semibold text-slate-900">{{ $bimbingan->dosen->nama }}</h4><p class="mt-1 text-xs text-slate-500">NIP {{ $bimbingan->dosen->nip }}</p></div></div>
        <div class="mt-6 flex flex-wrap gap-3">
            <a href="{{ route('admin.bimbingan.pergantian.create', $mahasiswa->id_mhs) }}"
            class="rounded-md bg-brand-700 px-5 py-3 text-xs font-semibold text-white transition hover:bg-brand-800">
                Ajukan Pergantian Pembimbing
            </a>
            <a href="{{ route('admin.bimbingan.index') }}"
            class="rounded-md border border-slate-200 bg-white px-5 py-3 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
                Kembali
            </a>
        </div>

        @else
            @if($errors->any())<div class="mb-5 rounded-md border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800"><ul class="list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            <form method="POST" action="{{ route('admin.bimbingan.store') }}">@csrf
                <input type="hidden" name="id_mhs" value="{{ $mahasiswa->id_mhs }}">
                <div class="space-y-2"><label for="dosenSearch" class="block text-xs font-medium   text-slate-600">Pilih dosen <span class="text-rose-500">*</span></label>
                    <div data-searchable-select class="relative"><input id="dosenSearch" data-select-search type="search" autocomplete="off" aria-expanded="false" aria-controls="dosenOptions" placeholder="Cari nama atau NIP dosen..." class="w-full rounded-md border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-brand-400 focus:ring-2 focus:ring-brand-100"><input type="hidden" name="id_dosen" data-select-value value="{{ old('id_dosen') }}"><div id="dosenOptions" data-select-options class="absolute z-30 mt-2 hidden max-h-64 w-full overflow-y-auto rounded-md border border-brand-200 bg-white p-2">@foreach($dosen as $dsn)<button type="button" data-option-id="{{ $dsn->id_dosen }}" data-option-search="{{ mb_strtolower($dsn->nama.' '.$dsn->nip) }}" data-option-label="{{ $dsn->nama }}" class="flex w-full flex-col gap-1 rounded-md px-4 py-3 text-left hover:bg-brand-50"><strong class="text-sm text-slate-900">{{ $dsn->nama }}</strong><span class="text-xs text-slate-500">NIP {{ $dsn->nip }}</span></button>@endforeach<div data-select-empty class="hidden px-4 py-3 text-xs text-slate-500">Dosen tidak ditemukan.</div></div></div>
                    <p class="text-xs leading-6 text-slate-500">Ketuk salah satu hasil pencarian agar pilihan tersimpan.</p></div>
                
{{-- KAPRODI PENGAMBIL KEPUTUSAN --}}
<div class="mt-5 space-y-2">
    <label class="block text-xs font-medium   text-slate-600">
        Kaprodi yang Menetapkan
        <span class="text-rose-500">*</span>
    </label>

    <select name="decided_by" required
        class="w-full rounded-md border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-brand-400 focus:ring-2 focus:ring-brand-100">

        <option value="">Pilih Kaprodi</option>

        @foreach($kaprodiPenetapan as $kaprodi)
            @if($kaprodi->dosen && $kaprodi->dosen->id_user)
                <option
                    value="{{ $kaprodi->dosen->id_user }}"
                    @selected(old('decided_by') == $kaprodi->dosen->id_user)
                >
                    {{ $kaprodi->dosen->nama }}
                </option>
            @endif
        @endforeach
    </select>

    <p class="text-xs text-slate-500">
        Pilih Kaprodi aktif yang telah menetapkan dosen pembimbing.
    </p>
</div>
        <div class="mt-5 rounded-md border border-brand-200 bg-brand-50 p-4">
            <label class="flex cursor-pointer items-start gap-3">
                <input
                    type="checkbox"
                    name="keputusan_kaprodi_dikonfirmasi"
                    value="1"
                    required
                    @checked(old('keputusan_kaprodi_dikonfirmasi'))
                    class="mt-1 h-4 w-4 rounded border-brand-300 text-brand-700"
                >

                <span class="text-sm leading-6 text-slate-700">
                    Saya mengonfirmasi bahwa penetapan dosen pembimbing
                    ini sudah diputuskan oleh Kaprodi dan saya hanya
                    mencatat hasil keputusan tersebut ke SIPOLAR.
                </span>
            </label>
        </div>
                <div class="mt-6 flex flex-wrap gap-3"><button type="submit" class="rounded-md bg-brand-700 px-6 py-3 text-xs font-semibold text-white hover:bg-brand-800">Pilih pembimbing</button><a href="{{ route('admin.bimbingan.index') }}" class="rounded-md border border-slate-200 px-6 py-3 text-xs font-semibold text-slate-700 hover:bg-slate-50">Batal</a></div>
            </form>
        @endif
    </div>
</div>
@endsection
