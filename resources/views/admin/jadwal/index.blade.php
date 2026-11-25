@extends('layouts.app')

@section('title', 'Penjadwalan Sempro')
@section('page-title', 'Penjadwalan Sempro')
@section('page-subtitle', 'Tetapkan jadwal dan lihat riwayat seminar proposal.')

@section('content')
<div class="rounded-[24px] border border-slate-200/80 bg-white p-5 shadow-[0_12px_38px_-26px_rgba(32,29,69,.32)] sm:p-7">
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 pb-5">
        <div>
            <h3 class="text-lg font-extrabold tracking-tight text-slate-900">Proposal Siap Dijadwalkan</h3>
            <p class="text-sm leading-6 text-slate-500">Hanya proposal dengan status <b>Disetujui</b> yang dapat dijadwalkan.</p>
        </div>
        <span class="inline-flex w-fit shrink-0 items-center gap-1.5 rounded-full px-3 py-1.5 text-[11px] font-bold tracking-wide bg-emerald-100 text-emerald-700"><span class="inline-block size-1.5 shrink-0 rounded-full bg-current"></span>{{ $proposal->count() }} proposal</span>
    </div>

    @if ($proposal->isEmpty())
        <div class="rounded-2xl border border-dashed border-violet-200 bg-violet-50/50 px-6 py-12 text-center">
            <h4 class="text-base font-bold text-slate-900">Belum ada proposal yang siap dijadwalkan</h4>
            <p class="text-sm leading-6 text-slate-500">Proposal akan muncul setelah dosen memberikan persetujuan.</p>
        </div>
    @else
        <div class="flex flex-col gap-3">
            @foreach ($proposal as $item)
                <div class="mb-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition-colors hover:border-violet-200">
                    <div class="mb-4 flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <div class="text-base font-bold tracking-tight text-slate-900">{{ $item->mahasiswa->nama }}</div>
                            <div class="text-slate-500">{{ $item->mahasiswa->nim }} · {{ $item->judul }}</div>
                        </div>
                        @include('partials.status-badge', ['status' => $item->status])
                    </div>

                    @if ($item->jadwal)
                        <div class="rounded-2xl border border-violet-100 bg-gradient-to-br from-violet-50 to-white p-4 text-sm leading-relaxed text-violet-900 sm:p-5">
                            <p class="text-sm leading-6 text-slate-500"><b>Jadwal sudah tersedia</b></p>
                            <p class="text-xs leading-relaxed text-slate-500">
                                {{ $item->jadwal->tanggal?->format('d F Y') ?? '-' }} ·
                                {{ $item->jadwal->waktu?->format('H:i') ?? '-' }} ·
                                {{ $item->jadwal->ruang }}
                            </p>
                        </div>
                    @else
                        <div class="flex flex-wrap items-center gap-2">
                            <a class="inline-flex min-h-10 items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-center text-sm font-semibold transition-all duration-200 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-violet-200 disabled:cursor-not-allowed disabled:opacity-60 border border-violet-700 bg-violet-700 text-white shadow-[0_6px_18px_-9px_rgba(109,40,217,.8)] hover:-translate-y-0.5 hover:bg-violet-800 active:translate-y-0 min-h-9 px-3 py-1.5 text-xs" href="{{ route('admin.jadwal.create', $item->id_prop) }}">Tetapkan Jadwal</a>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</div>
    <div class="rounded-[24px] border border-slate-200/80 bg-white p-5 shadow-[0_12px_38px_-26px_rgba(32,29,69,.32)] sm:p-7">
        <div class="mb-6 flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 pb-5">
            <div>
                <h3 class="text-lg font-extrabold tracking-tight text-slate-900">Riwayat Penjadwalan</h3>
                <p class="text-sm leading-6 text-slate-500">Daftar proposal yang sudah memiliki jadwal sempro.</p>
            </div>

            <span class="inline-flex w-fit shrink-0 items-center gap-1.5 rounded-full px-3 py-1.5 text-[11px] font-bold tracking-wide bg-emerald-100 text-emerald-700">
                <span class="inline-block size-1.5 shrink-0 rounded-full bg-current"></span>{{ $riwayat->count() }} terjadwal
            </span>
        </div>

        @if ($riwayat->isEmpty())
            <div class="rounded-2xl border border-dashed border-violet-200 bg-violet-50/50 px-6 py-12 text-center">
                <h4 class="text-base font-bold text-slate-900">Belum ada riwayat penjadwalan</h4>
                <p class="text-sm leading-6 text-slate-500">Proposal yang sudah dibuatkan jadwal akan muncul di sini.</p>
            </div>
        @else
            <div data-enhanced-table data-page-size="10">
              <div class="mb-4 flex flex-wrap items-center justify-between gap-3"><input data-table-search type="search" aria-label="Cari riwayat penjadwalan" placeholder="Cari mahasiswa, judul, ruang..." class="w-full max-w-sm rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-violet-400 focus:ring-4 focus:ring-violet-100"><span data-visible-count class="text-xs text-slate-500"></span></div>
              <div class="overflow-x-auto rounded-2xl border border-slate-100">
                <table class="min-w-full border-collapse text-left text-sm">
                    <thead class="bg-slate-50/80">
                        <tr>
                            <th class="whitespace-nowrap px-4 py-3.5 text-left text-[11px] font-bold uppercase tracking-[.11em] text-slate-500">Mahasiswa</th>
                            <th class="whitespace-nowrap px-4 py-3.5 text-left text-[11px] font-bold uppercase tracking-[.11em] text-slate-500">NIM</th>
                            <th class="whitespace-nowrap px-4 py-3.5 text-left text-[11px] font-bold uppercase tracking-[.11em] text-slate-500">Judul Proposal</th>
                            <th class="whitespace-nowrap px-4 py-3.5 text-left text-[11px] font-bold uppercase tracking-[.11em] text-slate-500">Tanggal</th>
                            <th class="whitespace-nowrap px-4 py-3.5 text-left text-[11px] font-bold uppercase tracking-[.11em] text-slate-500">Waktu</th>
                            <th class="whitespace-nowrap px-4 py-3.5 text-left text-[11px] font-bold uppercase tracking-[.11em] text-slate-500">Ruang</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($riwayat as $item)
                            <tr>
                                <td class="border-t border-slate-100 px-4 py-4 align-middle text-sm text-slate-700">{{ $item->mahasiswa->nama }}</td>
                                <td class="border-t border-slate-100 px-4 py-4 align-middle text-sm text-slate-700">{{ $item->mahasiswa->nim }}</td>
                                <td class="border-t border-slate-100 px-4 py-4 align-middle text-sm text-slate-700">{{ $item->judul }}</td>
                                <td class="border-t border-slate-100 px-4 py-4 align-middle text-sm text-slate-700">{{ $item->jadwal->tanggal?->format('d F Y') ?? '-' }}</td>
                                <td class="border-t border-slate-100 px-4 py-4 align-middle text-sm text-slate-700">{{ $item->jadwal->waktu ?? '-' }}</td>
                                <td class="border-t border-slate-100 px-4 py-4 align-middle text-sm text-slate-700">{{ $item->jadwal->ruang ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
              </div>
              <div data-table-pagination class="mt-4 flex flex-wrap items-center justify-end gap-2"></div>
            </div>
        @endif
    </div>
@endsection
