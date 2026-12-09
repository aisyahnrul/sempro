
@extends('layouts.app')

@section('title', 'Detail Dosen')
@section('page-title', 'Detail Dosen')
@section('page-subtitle', 'Informasi dosen dan role dalam sistem')

@section('content')
<div class="mx-auto max-w-6xl space-y-6">

    {{-- DETAIL DOSEN --}}
    <section class="rounded-md border border-slate-200 bg-white p-6  sm:p-9">

        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-6">
            <h2 class="text-xl font-semibold text-brand-900">
                {{ $dosen->nama }}
            </h2>

            <div class="flex flex-wrap gap-2">
                <span class="rounded-full bg-brand-100 px-4 py-2 text-xs font-medium text-brand-700">
                    Dosen Pembimbing
                </span>

                @if($kaprodiAktif)
                    <span class="rounded-full bg-amber-100 px-4 py-2 text-xs font-medium text-amber-800">
                        Kaprodi
                    </span>
                @endif
            </div>
        </div>

        <div class="mt-6 divide-y divide-slate-100">
            @foreach([
                ['NIP', $dosen->nip],
                ['Username', $dosen->user?->username ?? '-'],
                ['Maksimal Bimbingan', $dosen->max_bimbingan . ' mahasiswa'],
                ['Program Studi', $dosen->prodi?->nama_prodi ?? 'Belum ditetapkan'],
                ['Role dalam sistem', $kaprodiAktif ? 'Dosen dan Kaprodi' : 'Dosen'],
            ] as [$label, $value])

                <div class="flex flex-col gap-2 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <span class="text-xs font-medium   text-slate-400">
                        {{ $label }}
                    </span>

                    <span class="text-sm font-medium text-slate-900">
                        {{ $value }}
                    </span>
                </div>
            @endforeach
        </div>

        <div class="mt-6 flex flex-wrap gap-3 border-t border-slate-100 pt-6">
            <a href="{{ route('admin.dosen.index') }}"
               class="rounded-md border border-slate-200 px-5 py-3 text-sm font-medium text-slate-700">
                Kembali
            </a>

            <a href="{{ route('admin.dosen.edit', $dosen->id_dosen) }}"
               class="rounded-md bg-brand-700 px-5 py-3 text-sm font-medium text-white hover:bg-brand-800">
                Edit Data
            </a>
        </div>
    </section>

</div>
@endsection
