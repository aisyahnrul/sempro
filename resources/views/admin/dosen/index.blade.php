@extends('layouts.app')

@section('title', 'Kelola Dosen')
@section('page-title', 'Kelola Dosen')
@section('page-subtitle', 'Kelola akun dan kapasitas dosen pembimbing.')

@section('content')
@if(session('kredensial_sementara'))
    @php($kredensial = session('kredensial_sementara'))
    <div class="mb-5 rounded-2xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-900">
        <p class="font-bold">Kredensial sementara — salin sekarang</p>
        <p class="mt-1">Hanya tampil pada halaman ini setelah membuat akun atau reset. Berikan secara pribadi kepada pemilik akun.</p>
        <p class="mt-3"><strong>Username:</strong> {{ $kredensial['username'] }}</p>
        <p class="mt-2"><strong>Password sementara:</strong> <code class="rounded bg-white px-2 py-1 font-mono font-bold">{{ $kredensial['password'] }}</code></p>
        <p class="mt-3 text-xs">Password harus diganti pada login berikutnya. Jangan bagikan melalui grup publik.</p>
    </div>
@endif
<div class="rounded-[24px] border border-slate-200/80 bg-white p-5 shadow-[0_12px_38px_-26px_rgba(32,29,69,.32)] sm:p-7">
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 pb-5">
        <div>
            <h3 class="text-lg font-extrabold tracking-tight text-slate-900">Daftar Dosen</h3>
            <p class="text-sm leading-6 text-slate-500">Data dosen yang dapat ditugaskan sebagai pembimbing.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a class="inline-flex min-h-10 items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-center text-sm font-semibold transition-all duration-200 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-violet-200 disabled:cursor-not-allowed disabled:opacity-60 border border-slate-200 bg-white text-slate-700 hover:border-violet-300 hover:bg-violet-50 hover:text-violet-800 min-h-9 px-3 py-1.5 text-xs" href="{{ route('admin.mahasiswa.index') }}">Kelola Mahasiswa</a>
            <a class="inline-flex min-h-10 items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-center text-sm font-semibold transition-all duration-200 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-violet-200 disabled:cursor-not-allowed disabled:opacity-60 border border-violet-700 bg-violet-700 text-white shadow-[0_6px_18px_-9px_rgba(109,40,217,.8)] hover:-translate-y-0.5 hover:bg-violet-800 active:translate-y-0 min-h-9 px-3 py-1.5 text-xs" href="{{ route('admin.dosen.create') }}">＋ Tambah Dosen</a>
        </div>
    </div>

    @if ($dosen->isEmpty())
        <div class="rounded-2xl border border-dashed border-violet-200 bg-violet-50/50 px-6 py-12 text-center">
            <h4 class="text-base font-bold text-slate-900">Belum ada data dosen</h4>
            <p class="text-sm leading-6 text-slate-500">Tambahkan data dosen untuk mulai menentukan pembimbing.</p>
        </div>
    @else
        <div data-enhanced-table data-page-size="10">
  <div class="mb-4 flex flex-wrap items-center justify-between gap-3"><label class="sr-only" for="table-search-admin-dosen-index">Cari data</label><div class="relative w-full max-w-sm"><svg class="pointer-events-none absolute left-4 top-3 size-5 text-slate-400" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" fill="none"><circle cx="11" cy="11" r="6"/><path d="m16 16 4 4"/></svg><input id="table-search-admin-dosen-index" data-table-search type="search" placeholder="Cari data pada tabel..." class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-11 pr-4 text-sm outline-none focus:border-violet-400 focus:ring-4 focus:ring-violet-100"></div><span data-visible-count class="text-xs font-semibold text-slate-500"></span></div>
<div class="w-full overflow-x-auto rounded-2xl border border-slate-100">
            <table class="min-w-full border-collapse text-left text-sm">
                <thead class="bg-slate-50/80">
                    <tr>
                        <th class="whitespace-nowrap px-4 py-3.5 text-left text-[11px] font-bold uppercase tracking-[.11em] text-slate-500">No</th>
                        <th data-sort class="whitespace-nowrap px-4 py-3.5 text-left text-[11px] font-bold uppercase tracking-[.11em] text-slate-500">NIP</th>
                        <th data-sort class="whitespace-nowrap px-4 py-3.5 text-left text-[11px] font-bold uppercase tracking-[.11em] text-slate-500">Nama</th>
                        <th data-sort class="whitespace-nowrap px-4 py-3.5 text-left text-[11px] font-bold uppercase tracking-[.11em] text-slate-500">Username</th>
                        <th class="whitespace-nowrap px-4 py-3.5 text-left text-[11px] font-bold uppercase tracking-[.11em] text-slate-500">Max Bimbingan</th>
                        <th class="whitespace-nowrap px-4 py-3.5 text-left text-[11px] font-bold uppercase tracking-[.11em] text-slate-500">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($dosen as $dsn)
                    <tr>
                        <td class="border-t border-slate-100 px-4 py-4 align-middle text-sm text-slate-700">{{ $loop->iteration }}</td>
                        <td class="border-t border-slate-100 px-4 py-4 align-middle text-sm text-slate-700">{{ $dsn->nip }}</td>
                        <td class="border-t border-slate-100 px-4 py-4 align-middle text-sm text-slate-700"><b>{{ $dsn->nama }}</b></td>
                        <td class="border-t border-slate-100 px-4 py-4 align-middle text-sm text-slate-700">{{ $dsn->user->username }}</td>
                        <td class="border-t border-slate-100 px-4 py-4 align-middle text-sm text-slate-700"><span class="rounded-lg bg-violet-100 px-2 py-1 text-xs font-bold text-violet-700">{{ $dsn->max_bimbingan }} mahasiswa</span></td>
                        <td class="border-t border-slate-100 px-4 py-4 align-middle text-sm text-slate-700">
                            <div class="flex flex-wrap items-center gap-2">
                                <a class="inline-flex min-h-10 items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-center text-sm font-semibold transition-all duration-200 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-violet-200 disabled:cursor-not-allowed disabled:opacity-60 border border-slate-200 bg-white text-slate-700 hover:border-violet-300 hover:bg-violet-50 hover:text-violet-800 min-h-9 px-3 py-1.5 text-xs" href="{{ route('admin.dosen.show', $dsn->id_dosen) }}">Detail</a>
                                <a class="inline-flex min-h-10 items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-center text-sm font-semibold transition-all duration-200 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-violet-200 disabled:cursor-not-allowed disabled:opacity-60 border border-slate-200 bg-white text-slate-700 hover:border-violet-300 hover:bg-violet-50 hover:text-violet-800 min-h-9 px-3 py-1.5 text-xs" href="{{ route('admin.dosen.edit', $dsn->id_dosen) }}">Edit</a>
                                <form action="{{ route('admin.dosen.destroy', $dsn->id_dosen) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="inline-flex min-h-10 items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-center text-sm font-semibold transition-all duration-200 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-violet-200 disabled:cursor-not-allowed disabled:opacity-60 border border-red-200 bg-red-50 text-red-700 hover:bg-red-100 min-h-9 px-3 py-1.5 text-xs" type="submit" onclick="return confirm('Yakin ingin menghapus dosen ini?')">Hapus</button>
                                </form>
                            </div>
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
