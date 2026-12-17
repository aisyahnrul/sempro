@extends('layouts.app')
@section('title', 'Dosen Pembimbing')
@section('page-title', 'Dosen Pembimbing')
@section('page-subtitle', 'Kelola penugasan pembimbing dan monitor kapasitas bimbingan.')
@section('content')

<div class="rounded-md border border-slate-200 bg-white p-6 sm:p-7"
     data-enhanced-table
     data-page-size="8">

    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h3 class="text-lg font-semibold text-slate-900">
                Beban bimbingan dosen
            </h3>
            <p class="mt-1 text-sm text-slate-500">
                Pantau jumlah mahasiswa dan kapasitas rekomendasi setiap dosen.
            </p>
        </div>

        <span class="rounded-full bg-brand-100 px-3 py-1.5 text-xs font-semibold text-brand-700">
            {{ $dosen->count() }} dosen
        </span>
    </div>

    @if($dosen->isEmpty())
        <div class="rounded-md border border-dashed border-slate-200 px-5 py-10 text-center text-sm text-slate-500">
            Belum ada data dosen. Tambahkan melalui menu Kelola Pengguna.
        </div>
    @else

        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <div class="relative w-full max-w-md">
                <svg class="pointer-events-none absolute left-4 top-3.5 size-5 text-slate-400"
                     viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8">
                    <circle cx="11" cy="11" r="6"/>
                    <path d="m16 16 4 4"/>
                </svg>

                <input
                    data-table-search
                    type="search"
                    id="searchDosen"
                    placeholder="Cari nama atau NIP dosen..."
                    autocomplete="off"
                    class="w-full rounded-md border border-slate-200 bg-slate-50 py-3 pl-11 pr-4 text-sm outline-none focus:border-brand-400 focus:ring-2 focus:ring-brand-100"
                >
            </div>

            <span data-visible-count class="text-xs font-medium text-slate-500"></span>
        </div>

        <div class="overflow-x-auto rounded-md border border-slate-100">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-slate-50">
                    <tr>
                        <th data-sort class="whitespace-nowrap px-5 py-4 text-xs font-semibold text-slate-500">
                            Dosen
                        </th>
                        <th data-sort class="whitespace-nowrap px-5 py-4 text-center text-xs font-semibold text-slate-500">
                            Mahasiswa
                        </th>
                        <th data-sort class="whitespace-nowrap px-5 py-4 text-center text-xs font-semibold text-slate-500">
                            Kapasitas
                        </th>
                        <th data-sort class="whitespace-nowrap px-5 py-4 text-xs font-semibold text-slate-500">
                            Keterangan
                        </th>
                        <th class="whitespace-nowrap px-5 py-4 text-right text-xs font-semibold text-slate-500">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($dosen as $dsn)
                        @php
                            $count = $dsn->bimbingan_count;
                            $max = max(1, $dsn->max_bimbingan);
                        @endphp

                        <tr>
                            <td class="border-t border-slate-100 px-5 py-4">
                                <div class="font-medium text-slate-900">
                                    {{ $dsn->nama }}
                                </div>
                                <div class="mt-1 text-xs text-slate-500">
                                    NIP {{ $dsn->nip }}
                                </div>
                            </td>

                            <td class="border-t border-slate-100 px-5 py-4 text-center">
                                <span class="font-semibold text-slate-900">
                                    {{ $count }}
                                </span>
                            </td>

                            <td class="border-t border-slate-100 px-5 py-4 text-center text-slate-600">
                                {{ $max }} mahasiswa
                            </td>

                            <td class="border-t border-slate-100 px-5 py-4">
                                <span class="text-xs font-medium
                                    {{ $count > $max
                                        ? 'text-rose-600'
                                        : ($count == $max
                                            ? 'text-amber-700'
                                            : 'text-emerald-700') }}">
                                    {{ $count > $max
                                        ? 'Melebihi rekomendasi'
                                        : ($count == $max
                                            ? 'Kapasitas tercapai'
                                            : 'Sesuai rekomendasi') }}
                                </span>
                            </td>

                            <td class="border-t border-slate-100 px-5 py-4 text-right">
                                <a href="{{ route('admin.bimbingan.dosen_detail', $dsn->id_dosen) }}"
                                   class="inline-flex items-center rounded-md border border-brand-200 bg-white px-4 py-2 text-xs font-semibold text-brand-700 transition hover:bg-brand-50">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4 flex flex-wrap items-center justify-end gap-3"
             data-table-pagination></div>

    @endif
</div>
<div class="rounded-md border border-slate-200 bg-white p-6  sm:p-7" data-enhanced-table data-page-size="8">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3"><div><h3 class="text-lg font-semibold text-slate-900">Penentuan dosen pembimbing</h3><p class="mt-1 text-sm text-slate-500">Pilih mahasiswa untuk mencatat penetapan dosen pembimbing.</p></div><span class="rounded-full bg-brand-100 px-3 py-1.5 text-[11px] font-semibold text-brand-700">{{ $mahasiswa->count() }} mahasiswa</span></div>
    @if($mahasiswa->isEmpty())
        <div class="rounded-md border border-dashed border-brand-200 bg-brand-50 p-12 text-center"><h4 class="font-semibold text-slate-800">Belum ada mahasiswa</h4><p class="mt-2 text-sm text-slate-500">Tambahkan data mahasiswa terlebih dahulu.</p></div>
    @else
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3"><label for="searchMahasiswa" class="sr-only">Cari mahasiswa</label><div class="relative w-full max-w-md"><svg class="pointer-events-none absolute left-4 top-3.5 size-5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="6"/><path d="m16 16 4 4"/></svg><input data-table-search type="search" id="searchMahasiswa" placeholder="Cari nama atau NIM mahasiswa..." autocomplete="off" class="w-full rounded-md border border-slate-200 bg-slate-50 py-3 pl-11 pr-4 text-sm outline-none focus:border-brand-400 focus:ring-2 focus:ring-brand-100"></div><span data-visible-count class="text-xs font-medium text-slate-500"></span></div>
        <div class="overflow-x-auto rounded-md border border-slate-100"><table class="min-w-full text-left text-sm"><thead class="bg-slate-50"><tr><th data-sort class="px-5 py-4 text-xs font-medium   text-slate-500">Mahasiswa <span class="text-brand-400">↕</span></th><th class="px-5 py-4 text-right text-xs font-medium   text-slate-500">Aksi</th></tr></thead><tbody>@foreach($mahasiswa as $mhs)<tr><td class="border-t border-slate-100 px-5 py-4"><div class="flex items-center gap-3"><span class="flex size-10 shrink-0 items-center justify-center rounded-md bg-brand-100 font-semibold text-brand-700">{{ mb_strtoupper(mb_substr($mhs->nama,0,1)) }}</span><div><p class="font-medium text-slate-900">{{ $mhs->nama }}</p><p class="mt-1 text-xs text-slate-500">{{ $mhs->nim }} @if($mhs->bimbingan->isNotEmpty()) · <span class="font-semibold text-emerald-600">Sudah dibimbing</span>@else · <span class="font-semibold text-amber-700">Belum ditetapkan</span>@endif</p></div></div></td><td class="border-t border-slate-100 px-5 py-4 text-right"><a href="{{ route('admin.bimbingan.detail',$mhs->id_mhs) }}" class="inline-flex items-center gap-1 rounded-md border border-brand-200 bg-white px-4 py-2 text-xs font-semibold text-brand-700 transition hover:bg-brand-50">Detail <span>↗</span></a></td></tr>@endforeach</tbody></table></div><div class="mt-4 flex flex-wrap items-center justify-end gap-3" data-table-pagination></div>
    @endif
</div>
@endsection
