@extends('layouts.app')

@section('title', 'Keputusan Pergantian Pembimbing')
@section('page-title', 'Keputusan Pergantian Pembimbing')
@section('page-subtitle', 'Tinjau permohonan mahasiswa dan tetapkan keputusan akademik.')

@section('content')
<div class="mx-auto max-w-6xl space-y-6">
    {{-- HEADER HALAMAN --}}
    <section class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h2 class="mt-4 text-xl font-semibold text-brand-900 sm:text-xl">
                Keputusan Pergantian Pembimbing
            </h2>
            <p class="mt-2 max-w-2xl text-sm leading-7 text-slate-500">
                Periksa alasan pengajuan mahasiswa, kemudian tentukan dosen pengganti atau berikan alasan penolakan.
            </p>
        </div>
        <a href="{{ route('kaprodi.dashboard') }}"
           class="inline-flex shrink-0 items-center justify-center gap-2 rounded-md border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 transition hover:border-brand-200 hover:bg-brand-50 hover:text-brand-800">
            <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6" />
            </svg>
            Dashboard Kaprodi
        </a>
    </section>

    {{-- INFORMASI RINGKAS --}}
    <section class="rounded-lg border border-slate-200 bg-white px-5 py-4 text-slate-800 sm:px-7">
        <div class="relative flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500">Daftar permohonan</p>
                <p class="mt-2 text-3xl font-semibold">{{ $pengajuan->total() }}</p>
                <p class="mt-1 text-sm text-slate-500">Total permohonan pergantian pembimbing yang tercatat.</p>
            </div>
            <a href="{{ route('notifikasi.index') }}"
               class="inline-flex w-fit items-center gap-2 rounded-md border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-brand-700 transition hover:bg-brand-50">
                <svg class="size-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4"/>
                </svg>
                Pusat Notifikasi
            </a>
        </div>
    </section>

    {{-- TABEL PERMOHONAN --}}
    <section class="overflow-hidden rounded-md border border-slate-200/90 bg-white">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-5 sm:px-6">
            <div>
                <h3 class="text-base font-semibold text-brand-900">Daftar Pengajuan Mahasiswa</h3>
                <p class="mt-1 text-xs leading-5 text-slate-500">Permohonan terbaru ditampilkan lebih dulu.</p>
            </div>
            <span class="rounded-md bg-brand-50 px-3 py-1.5 text-xs font-semibold text-brand-700">
                {{ $pengajuan->total() }} Pengajuan
            </span>
        </div>

        @if($pengajuan->isEmpty())
            <div class="flex flex-col items-center px-6 py-16 text-center">
                <div class="flex size-16 items-center justify-center rounded-md bg-brand-50 text-brand-600">
                    <svg class="size-8" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h11M8 12h11M8 17h7M4 7h.01M4 12h.01M4 17h.01"/>
                    </svg>
                </div>
                <h4 class="mt-5 text-base font-semibold text-brand-900">Belum ada permohonan</h4>
                <p class="mt-2 max-w-md text-sm leading-6 text-slate-500">Permohonan pergantian pembimbing dari mahasiswa program studi Anda akan tampil di sini.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[920px] text-left">
                    <thead class="bg-slate-50 text-xs font-semibold text-slate-500">
                        <tr>
                            <th scope="col" class="px-6 py-4">Mahasiswa</th>
                            <th scope="col" class="px-6 py-4">Sumber Pengajuan</th>
                            <th scope="col" class="px-5 py-4">Pembimbing Saat Pengajuan</th>
                            <th scope="col" class="px-5 py-4">Alasan Pengajuan</th>
                            <th scope="col" class="px-5 py-4">Status</th>
                            <th scope="col" class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($pengajuan as $item)
                            <tr class="transition hover:bg-brand-50/40">
                                <td class="px-6 py-3 align-middle">
                                    <p class="font-semibold text-slate-800">{{ $item->mahasiswa?->nama ?? 'Mahasiswa tidak ditemukan' }}</p>
                                    <p class="mt-1 text-xs text-slate-500">NIM: {{ $item->mahasiswa?->nim ?? '-' }}</p>
                                    <p class="mt-1 text-xs text-slate-400">{{ $item->created_at?->format('d M Y') ?? '-' }}</p>
                                </td>
                                <td class="px-5 py-3 align-middle">
                                <span class="rounded-md px-3 py-1.5 text-xs font-semibold
                                    {{ $item->sumber === 'admin'
                                        ? 'bg-blue-50 text-blue-700'
                                        : 'bg-violet-50 text-violet-700' }}">
                                    {{ $item->sumber === 'admin' ? 'Admin' : 'Mahasiswa' }}
                                </span>
                            </td>
                                <td class="px-5 py-3 align-middle text-sm font-semibold text-slate-700">
                                    {{ $item->dosenSaatIni?->nama ?? '-' }}
                                </td>
                                <td class="max-w-[280px] px-5 py-3 align-middle">
                                    <p class="text-sm leading-6 text-slate-600" title="{{ $item->alasan }}">
                                        {{ \Illuminate\Support\Str::limit($item->alasan, 95) }}
                                    </p>
                                </td>
                                <td class="px-5 py-3 align-middle">
                                    @if($item->status === 'Diajukan')
                                        <span class="inline-flex items-center gap-2 whitespace-nowrap rounded-md bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-200">
                                        Menunggu Keputusan
                                        </span>
                                    @elseif($item->status === 'Disetujui')
                                        <span class="inline-flex items-center gap-2 rounded-md bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200">
                                            Disetujui
                                        </span>
                                    @elseif($item->status === 'Ditolak')
                                        <span class="inline-flex items-center gap-2 rounded-md bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 ring-1 ring-inset ring-rose-200">
                                            Ditolak
                                        </span>
                                    @else
                                        <span class="text-xs font-semibold text-slate-500">{{ $item->status }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-5 text-right align-middle">
                                    <a href="{{ route('kaprodi.pergantian.show', $item->id_pengajuan) }}"
                                       class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md px-4 py-2.5 text-xs font-semibold transition {{ $item->status === 'Diajukan' ? 'bg-violet-700 text-white shadow-[0_8px_18px_-10px_rgba(109,40,217,.8)] hover:bg-violet-800' : 'border border-slate-200 bg-white text-slate-700 hover:border-violet-200 hover:bg-violet-50 hover:text-violet-800' }}">
                                        {{ $item->status === 'Diajukan' ? 'Putuskan' : 'Lihat Detail' }}
                                        <svg class="size-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($pengajuan->hasPages())
                <div class="border-t border-slate-100 px-5 py-4 sm:px-6">
                    {{ $pengajuan->links() }}
                </div>
            @endif
        @endif
    </section>
</div>
@endsection
