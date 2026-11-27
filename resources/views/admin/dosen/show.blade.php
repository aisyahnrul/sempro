
@extends('layouts.app')

@section('title', 'Detail Dosen')
@section('page-title', 'Detail Dosen')
@section('page-subtitle', 'Informasi dosen dan riwayat jabatan')

@section('content')
<div class="mx-auto max-w-6xl space-y-6">

    {{-- DETAIL DOSEN --}}
    <section class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-sm sm:p-9">

        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-6">
            <h2 class="text-xl font-extrabold text-[#302258]">
                {{ $dosen->nama }}
            </h2>

            <div class="flex flex-wrap gap-2">
                <span class="rounded-full bg-violet-100 px-4 py-2 text-xs font-bold text-violet-700">
                    Dosen Pembimbing
                </span>

                @if($kaprodiAktif)
                    <span class="rounded-full bg-amber-100 px-4 py-2 text-xs font-bold text-amber-800">
                        Kaprodi Aktif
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
                ['Jabatan', $kaprodiAktif ? 'Ketua Program Studi (Kaprodi)' : 'Dosen Pembimbing'],
            ] as [$label, $value])

                <div class="flex flex-col gap-2 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <span class="text-xs font-bold uppercase tracking-wide text-slate-400">
                        {{ $label }}
                    </span>

                    <span class="text-sm font-bold text-slate-900">
                        {{ $value }}
                    </span>
                </div>
            @endforeach
        </div>

        <div class="mt-6 flex flex-wrap gap-3 border-t border-slate-100 pt-6">
            <a href="{{ route('admin.dosen.index') }}"
               class="rounded-xl border border-slate-200 px-5 py-3 text-sm font-bold text-slate-700">
                Kembali
            </a>

            <a href="{{ route('admin.dosen.edit', $dosen->id_dosen) }}"
               class="rounded-xl bg-violet-700 px-5 py-3 text-sm font-bold text-white hover:bg-violet-800">
                Edit Data
            </a>
        </div>
    </section>

    {{-- RIWAYAT JABATAN --}}
    <section class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-sm sm:p-9">
        <h3 class="text-lg font-extrabold text-[#302258]">
            Riwayat Jabatan Kaprodi
        </h3>

        <p class="mt-2 text-sm text-slate-500">
            Riwayat penetapan dosen sebagai Ketua Program Studi.
        </p>

        <div class="mt-6 overflow-x-auto">
            <table class="w-full min-w-[600px] text-left text-sm">
                <thead class="bg-slate-50 text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Jabatan</th>
                        <th class="px-4 py-3">Prodi</th>
                        <th class="px-4 py-3">Mulai</th>
                        <th class="px-4 py-3">Selesai</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($riwayatKaprodi as $riwayat)
                        @php
                            $aktif = $riwayat->tanggal_mulai->lte(today())
                                && (
                                    !$riwayat->tanggal_selesai ||
                                    $riwayat->tanggal_selesai->gte(today())
                                );
                        @endphp

                        <tr>
                            <td class="px-4 py-4 font-semibold">
                                Ketua Program Studi
                            </td>

                            <td class="px-4 py-4">
                                {{ $riwayat->prodi?->nama_prodi ?? '-' }}
                            </td>

                            <td class="px-4 py-4">
                                {{ $riwayat->tanggal_mulai->format('d/m/Y') }}
                            </td>

                            <td class="px-4 py-4">
                                {{ $riwayat->tanggal_selesai?->format('d/m/Y') ?? '-' }}
                            </td>

                            <td class="px-4 py-4">
                                <span class="rounded-full px-3 py-1 text-xs font-bold {{ $aktif ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $aktif ? 'Aktif' : 'Selesai' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-500">
                                Belum pernah menjabat sebagai Kaprodi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
