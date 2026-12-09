@extends('layouts.app')

@section('title', 'Kelola Mahasiswa & Dosen')
@section('page-title', 'Kelola Mahasiswa & Dosen')
@section('page-subtitle', 'Kelola data akun mahasiswa yang menggunakan SIPOLAR.')

@section('content')
@if(session('kredensial_sementara'))
    @php($kredensial = session('kredensial_sementara'))
    <div class="mb-5 rounded-md border border-amber-200 bg-amber-50 p-5 text-sm text-amber-900">
        <p class="font-medium">Kredensial sementara — salin sekarang</p>
        <p class="mt-1">Hanya tampil pada halaman ini setelah membuat akun atau reset. Berikan secara pribadi kepada pemilik akun.</p>
        <p class="mt-3"><strong>Username:</strong> {{ $kredensial['username'] }}</p>
        <p class="mt-2"><strong>Password sementara:</strong> <code class="rounded bg-white px-2 py-1 font-mono font-medium">{{ $kredensial['password'] }}</code></p>
        <p class="mt-3 text-xs">Password harus diganti pada login berikutnya. Jangan bagikan melalui grup publik.</p>
    </div>
@endif
<div class="rounded-md border border-slate-200/80 bg-white p-5  sm:p-7">
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 pb-5">
        <div>
            <h3 class="text-lg font-semibold tracking-tight text-slate-900">Daftar Mahasiswa</h3>
            <p class="text-sm leading-6 text-slate-500">Data mahasiswa yang terdaftar pada sistem.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a class="inline-flex min-h-10 items-center justify-center gap-2 rounded-md px-4 py-2.5 text-center text-sm font-semibold transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-200 disabled:cursor-not-allowed disabled:opacity-60 border border-slate-200 bg-white text-slate-700 hover:border-brand-300 hover:bg-brand-50 hover:text-brand-800 min-h-9 px-3 py-1.5 text-xs" href="{{ route('admin.dosen.index') }}">Kelola Dosen</a>
            <a class="inline-flex min-h-10 items-center justify-center gap-2 rounded-md px-4 py-2.5 text-center text-sm font-semibold transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-200 disabled:cursor-not-allowed disabled:opacity-60 border border-brand-700 bg-brand-700 text-white   hover:bg-brand-800  min-h-9 px-3 py-1.5 text-xs" href="{{ route('admin.mahasiswa.create') }}">＋ Tambah Mahasiswa</a>
        </div>
    </div>

    @if ($mahasiswa->isEmpty())
        <div class="rounded-md border border-dashed border-brand-200 bg-brand-50/50 px-6 py-12 text-center">
            <h4 class="text-base font-medium text-slate-900">Belum ada data mahasiswa</h4>
            <p class="text-sm leading-6 text-slate-500">Tambahkan data mahasiswa untuk mulai menggunakan sistem.</p>
        </div>
    @else
        <div data-enhanced-table data-page-size="10">
  <div class="mb-4 flex flex-wrap items-center justify-between gap-3"><label class="sr-only" for="table-search-admin-mahasiswa-index">Cari data</label><div class="relative w-full max-w-sm"><svg class="pointer-events-none absolute left-4 top-3 size-5 text-slate-400" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" fill="none"><circle cx="11" cy="11" r="6"/><path d="m16 16 4 4"/></svg><input id="table-search-admin-mahasiswa-index" data-table-search type="search" placeholder="Cari data pada tabel..." class="w-full rounded-md border border-slate-200 bg-slate-50 py-3 pl-11 pr-4 text-sm outline-none focus:border-brand-400 focus:ring-2 focus:ring-brand-100"></div><span data-visible-count class="text-xs font-semibold text-slate-500"></span></div>
<div class="w-full overflow-x-auto rounded-md border border-slate-100">
            <table class="min-w-full border-collapse text-left text-sm">
                <thead class="bg-slate-50/80">
                    <tr>
                        <th class="whitespace-nowrap px-4 py-3.5 text-left text-[11px] font-medium   text-slate-500">No</th>
                        <th data-sort class="whitespace-nowrap px-4 py-3.5 text-left text-[11px] font-medium   text-slate-500">NIM</th>
                        <th data-sort class="whitespace-nowrap px-4 py-3.5 text-left text-[11px] font-medium   text-slate-500">Nama</th>
                        <th data-sort class="whitespace-nowrap px-4 py-3.5 text-left text-[11px] font-medium   text-slate-500">Username</th>
                        <th class="whitespace-nowrap px-4 py-3.5 text-left text-[11px] font-medium   text-slate-500">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($mahasiswa as $mhs)
                    <tr>
                        <td class="border-t border-slate-100 px-4 py-4 align-middle text-sm text-slate-700">{{ $loop->iteration }}</td>
                        <td class="border-t border-slate-100 px-4 py-4 align-middle text-sm text-slate-700">{{ $mhs->nim }}</td>
                        <td class="border-t border-slate-100 px-4 py-4 align-middle text-sm text-slate-700"><b>{{ $mhs->nama }}</b></td>
                        <td class="border-t border-slate-100 px-4 py-4 align-middle text-sm text-slate-700">{{ $mhs->user->username }}</td>
                        <td class="border-t border-slate-100 px-4 py-4 align-middle text-sm text-slate-700">
                            <div class="flex flex-wrap items-center gap-2">
                                <a class="inline-flex min-h-10 items-center justify-center gap-2 rounded-md px-4 py-2.5 text-center text-sm font-semibold transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-200 disabled:cursor-not-allowed disabled:opacity-60 border border-slate-200 bg-white text-slate-700 hover:border-brand-300 hover:bg-brand-50 hover:text-brand-800 min-h-9 px-3 py-1.5 text-xs" href="{{ route('admin.mahasiswa.show', $mhs->id_mhs) }}">Detail</a>
                                <a class="inline-flex min-h-10 items-center justify-center gap-2 rounded-md px-4 py-2.5 text-center text-sm font-semibold transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-200 disabled:cursor-not-allowed disabled:opacity-60 border border-slate-200 bg-white text-slate-700 hover:border-brand-300 hover:bg-brand-50 hover:text-brand-800 min-h-9 px-3 py-1.5 text-xs" href="{{ route('admin.mahasiswa.edit', $mhs->id_mhs) }}">Edit</a>
                                <form action="{{ route('admin.mahasiswa.destroy', $mhs->id_mhs) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="inline-flex min-h-10 items-center justify-center gap-2 rounded-md px-4 py-2.5 text-center text-sm font-semibold transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-200 disabled:cursor-not-allowed disabled:opacity-60 border border-red-200 bg-red-50 text-red-700 hover:bg-red-100 min-h-9 px-3 py-1.5 text-xs" type="submit" onclick="return confirm('Yakin ingin menghapus mahasiswa ini?')">Hapus</button>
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
