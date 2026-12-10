@extends('layouts.app')
@section('title', 'Pengajuan Ganti Dosen')
@section('page-title', 'Pengajuan Ganti Dosen')
@section('page-subtitle', 'Sistem Pengajuan Proposal SEMPRO')

@section('content')

<div class="rounded-md border border-slate-200/80 bg-white p-5  sm:p-7">
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 pb-5">
        <div>
            <h3 class="text-lg font-semibold tracking-tight text-slate-900">Pengajuan Pergantian Dosen</h3>
            <p class="text-sm leading-6 text-slate-500">
                Daftar pengajuan pergantian dosen pembimbing dari mahasiswa.
            </p>
        </div>
    </div>

    @if ($pengajuan->isEmpty())
        <div class="rounded-md border border-dashed border-brand-200 bg-brand-50/50 px-6 py-12 text-center">
            <h4 class="text-base font-medium text-slate-900">Belum ada pengajuan</h4>
            <p class="text-sm leading-6 text-slate-500">Belum ada mahasiswa yang mengajukan pergantian dosen pembimbing.</p>
        </div>
    @else
        <div data-enhanced-table data-page-size="10">
  <div class="mb-4 flex flex-wrap items-center justify-between gap-3"><label class="sr-only" for="table-search-admin-bimbingan-pengajuan_ganti">Cari data</label><div class="relative w-full max-w-sm"><svg class="pointer-events-none absolute left-4 top-3 size-5 text-slate-400" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" fill="none"><circle cx="11" cy="11" r="6"/><path d="m16 16 4 4"/></svg><input id="table-search-admin-bimbingan-pengajuan_ganti" data-table-search type="search" placeholder="Cari data pada tabel..." class="w-full rounded-md border border-slate-200 bg-slate-50 py-3 pl-11 pr-4 text-sm outline-none focus:border-brand-400 focus:ring-2 focus:ring-brand-100"></div><span data-visible-count class="text-xs font-semibold text-slate-500"></span></div>
<div class="w-full overflow-x-auto rounded-md border border-slate-100">
            <table class="min-w-full border-collapse text-left text-sm">
                <thead class="bg-slate-50/80">
                    <tr>
                        <th data-sort class="whitespace-nowrap px-4 py-3.5 text-left text-[11px] font-medium   text-slate-500">Mahasiswa</th>
                        <th data-sort class="whitespace-nowrap px-4 py-3.5 text-left text-[11px] font-medium   text-slate-500">Dosen Saat Ini</th>
                        <th class="whitespace-nowrap px-4 py-3.5 text-left text-[11px] font-medium text-slate-500">
                            Sumber Pengajuan
                        </th>
                        <th data-sort class="whitespace-nowrap px-4 py-3.5 text-left text-[11px] font-medium   text-slate-500">Alasan</th>
                        <th class="whitespace-nowrap px-4 py-3.5 text-left text-[11px] font-medium   text-slate-500">Status</th>
                        <th class="whitespace-nowrap px-4 py-3.5 text-left text-[11px] font-medium   text-slate-500">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($pengajuan as $item)
                        <tr>
                            <td class="border-t border-slate-100 px-4 py-4 align-middle text-sm text-slate-700">
                                <b>{{ $item->mahasiswa->nama }}</b><br>
                                <span class="text-slate-500">
                                    {{ $item->mahasiswa->nim }}
                                </span>
                            </td>

                            <td class="border-t border-slate-100 px-4 py-4 align-middle text-sm text-slate-700">
                                {{ $item->dosenSaatIni->nama ?? '-' }}
                            </td>
                            <td class="border-t border-slate-100 px-4 py-4 align-middle text-sm">
                                {{ $item->sumber === 'admin' ? 'Admin' : 'Mahasiswa' }}
                            </td>
                            <td class="border-t border-slate-100 px-4 py-4 align-middle text-sm text-slate-700">
                                {{ $item->alasan }}
                            </td>

                            <td class="border-t border-slate-100 px-4 py-4 align-middle text-sm text-slate-700">
                                @if ($item->status === 'Diajukan')
                                    <span class="inline-flex w-fit shrink-0 items-center gap-1.5 rounded-full px-3 py-1.5 text-[11px] font-medium  bg-amber-100 text-amber-800">
                                        <span class="inline-block size-1.5 shrink-0 rounded-full bg-current"></span>
                                        Diajukan
                                    </span>
                                @elseif ($item->status === 'Disetujui')
                                    <span class="inline-flex w-fit shrink-0 items-center gap-1.5 rounded-full px-3 py-1.5 text-[11px] font-medium  bg-emerald-100 text-emerald-700">
                                        <span class="inline-block size-1.5 shrink-0 rounded-full bg-current"></span>
                                        Disetujui
                                    </span>
                                @else
                                    <span class="inline-flex w-fit shrink-0 items-center gap-1.5 rounded-full px-3 py-1.5 text-[11px] font-medium  bg-rose-100 text-rose-700">
                                        <span class="inline-block size-1.5 shrink-0 rounded-full bg-current"></span>
                                        Ditolak
                                    </span>
                                @endif
                            </td>

                            <td class="border-t border-slate-100 px-4 py-4 align-middle text-sm text-slate-700">             
                            @if ($item->status === 'Diajukan')
                                <span class="inline-flex items-center gap-2 rounded-md bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-700">
                                    <span class="size-2 rounded-full bg-amber-500"></span>
                                    Menunggu keputusan Kaprodi
                                </span>
                            @else
                                <span class="text-xs font-medium text-slate-500">
                                    Sudah diproses
                                </span>
                            @endif
                            </td>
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