@extends('layouts.app')

@section('title', 'Mahasiswa Bimbingan')
@section('page-title', 'Mahasiswa Bimbingan')
@section('page-subtitle', 'Daftar mahasiswa yang ditugaskan untuk bimbingan Anda.')

@section('content')

<div class="rounded-[24px] border border-slate-200/80 bg-white p-5 shadow-[0_12px_38px_-26px_rgba(32,29,69,.32)] sm:p-7">

    <div class="mb-6 flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 pb-5">

        <div>

            <h3 class="text-lg font-extrabold tracking-tight text-slate-900">Daftar Mahasiswa</h3>

            <p class="text-sm leading-6 text-slate-500">
                Pilih mahasiswa yang sudah mengajukan proposal untuk melakukan review.
            </p>

        </div>

        <span class="inline-flex w-fit shrink-0 items-center gap-1.5 rounded-full px-3 py-1.5 text-[11px] font-bold tracking-wide bg-violet-100 text-violet-700">
            <span class="inline-block size-1.5 shrink-0 rounded-full bg-current"></span>
            {{ $bimbingan->count() }} mahasiswa
        </span>

    </div>


    @if ($bimbingan->isEmpty())

        <div class="rounded-2xl border border-dashed border-violet-200 bg-violet-50/50 px-6 py-12 text-center">

            <h4 class="text-base font-bold text-slate-900">Belum ada mahasiswa bimbingan</h4>

            <p class="text-sm leading-6 text-slate-500">
                Prodi belum menetapkan mahasiswa kepada Anda.
            </p>

        </div>

    @else

        <div data-enhanced-table data-page-size="10">
  <div class="mb-4 flex flex-wrap items-center justify-between gap-3"><label class="sr-only" for="table-search-dosen-bimbingan-index">Cari data</label><div class="relative w-full max-w-sm"><svg class="pointer-events-none absolute left-4 top-3 size-5 text-slate-400" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" fill="none"><circle cx="11" cy="11" r="6"/><path d="m16 16 4 4"/></svg><input id="table-search-dosen-bimbingan-index" data-table-search type="search" placeholder="Cari data pada tabel..." class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-11 pr-4 text-sm outline-none focus:border-violet-400 focus:ring-4 focus:ring-violet-100"></div><span data-visible-count class="text-xs font-semibold text-slate-500"></span></div>
<div class="w-full overflow-x-auto rounded-2xl border border-slate-100">

            <table class="min-w-full border-collapse text-left text-sm">

                <thead class="bg-slate-50/80">

                    <tr>
                        <th data-sort class="whitespace-nowrap px-4 py-3.5 text-left text-[11px] font-bold uppercase tracking-[.11em] text-slate-500">Mahasiswa</th>
                        <th data-sort class="whitespace-nowrap px-4 py-3.5 text-left text-[11px] font-bold uppercase tracking-[.11em] text-slate-500">NIM</th>
                        <th data-sort class="whitespace-nowrap px-4 py-3.5 text-left text-[11px] font-bold uppercase tracking-[.11em] text-slate-500">Judul Proposal</th>
                        <th class="whitespace-nowrap px-4 py-3.5 text-left text-[11px] font-bold uppercase tracking-[.11em] text-slate-500">Aksi</th>
                    </tr>

                </thead>


                <tbody>

                    @foreach ($bimbingan as $item)

                        @php
                            $proposal = $item->mahasiswa->proposal->first();
                        @endphp


                        <tr>

                            <td class="border-t border-slate-100 px-4 py-4 align-middle text-sm text-slate-700">
                                <b>
                                    {{ $item->mahasiswa->nama }}
                                </b>
                            </td>


                            <td class="border-t border-slate-100 px-4 py-4 align-middle text-sm text-slate-700">
                                <span class="text-slate-500">
                                    {{ $item->mahasiswa->nim }}
                                </span>
                            </td>


                            <td class="border-t border-slate-100 px-4 py-4 align-middle text-sm text-slate-700">

                                {{ $proposal->judul ?? 'Belum mengajukan' }}

                            </td>


                            <td class="border-t border-slate-100 px-4 py-4 align-middle text-sm text-slate-700">

                                @if ($proposal)

                                    <a
                                        href="{{ route('dosen.review.show', $proposal->id_prop) }}"
                                        class="inline-flex min-h-10 items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-center text-sm font-semibold transition-all duration-200 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-violet-200 disabled:cursor-not-allowed disabled:opacity-60 border border-violet-700 bg-violet-700 text-white shadow-[0_6px_18px_-9px_rgba(109,40,217,.8)] hover:-translate-y-0.5 hover:bg-violet-800 active:translate-y-0 min-h-9 px-3 py-1.5 text-xs"
                                    >
                                        Review Proposal
                                    </a>

                                @else

                                    <span class="text-slate-500">
                                        Menunggu pengajuan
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