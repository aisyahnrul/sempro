@extends('layouts.app')
@section('title', 'Proses Pengajuan Ganti Dosen')
@section('page-title', 'Proses Pengajuan Ganti Dosen')
@section('page-subtitle', 'Sistem Pengajuan Proposal SEMPRO')

@section('content')

<div class="max-w-[860px] rounded-[24px] border border-slate-200/80 bg-white p-5 shadow-[0_12px_38px_-26px_rgba(32,29,69,.32)] sm:p-7">
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 pb-5">
        <div>
            <h3 class="text-lg font-extrabold tracking-tight text-slate-900">Data Pengajuan</h3>
            <p class="text-sm leading-6 text-slate-500">
                Tinjau informasi mahasiswa sebelum memproses pengajuan.
            </p>
        </div>
    </div>

    <div class="flex flex-col gap-1 border-b border-slate-100 py-3 last:border-b-0 sm:flex-row sm:items-start sm:justify-between sm:gap-6">
        <span class="text-xs font-semibold uppercase tracking-[.08em] text-slate-400 sm:w-2/5">Nama</span>
        <span class="min-w-0 break-words text-sm font-semibold text-slate-800 sm:w-3/5 sm:text-right">{{ $pengajuan->mahasiswa->nama }}</span>
    </div>

    <div class="flex flex-col gap-1 border-b border-slate-100 py-3 last:border-b-0 sm:flex-row sm:items-start sm:justify-between sm:gap-6">
        <span class="text-xs font-semibold uppercase tracking-[.08em] text-slate-400 sm:w-2/5">NIM</span>
        <span class="min-w-0 break-words text-sm font-semibold text-slate-800 sm:w-3/5 sm:text-right">{{ $pengajuan->mahasiswa->nim }}</span>
    </div>

    <div class="flex flex-col gap-1 border-b border-slate-100 py-3 last:border-b-0 sm:flex-row sm:items-start sm:justify-between sm:gap-6">
        <span class="text-xs font-semibold uppercase tracking-[.08em] text-slate-400 sm:w-2/5">Dosen Saat Ini</span>
        <span class="min-w-0 break-words text-sm font-semibold text-slate-800 sm:w-3/5 sm:text-right">{{ $pengajuan->dosenSaatIni->nama }}</span>
    </div>

    <div class="flex flex-col gap-1 border-b border-slate-100 py-3 last:border-b-0 sm:flex-row sm:items-start sm:justify-between sm:gap-6">
        <span class="text-xs font-semibold uppercase tracking-[.08em] text-slate-400 sm:w-2/5">Alasan Pengajuan</span>
        <span class="min-w-0 break-words text-sm font-semibold text-slate-800 sm:w-3/5 sm:text-right">{{ $pengajuan->alasan }}</span>
    </div>
</div>

<div class="rounded-[24px] border border-slate-200/80 bg-white p-5 shadow-[0_12px_38px_-26px_rgba(32,29,69,.32)] sm:p-7">
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 pb-5">
        <h3 class="text-lg font-extrabold tracking-tight text-slate-900">Setujui Pengajuan</h3>
    </div>

    @if ($errors->any())
        <div class="mb-5 rounded-2xl border px-4 py-3 text-sm font-medium border-rose-200 bg-rose-50 text-rose-800">
            <ul class="list-disc space-y-1 pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        method="POST"
        action="{{ route(
            'admin.bimbingan.pengajuan_ganti.setujui',
            $pengajuan->id_pengajuan
        ) }}"
    >
        @csrf
        @method('PUT')

        <div class="mb-5 space-y-2">
            <label for="id_dosen_baru" class="mb-1 block text-xs font-bold uppercase tracking-[.09em] text-slate-600">
                Dosen Pembimbing Baru <span class="ml-1 text-rose-500">*</span>
            </label>

            <select
                id="id_dosen_baru"
                name="id_dosen_baru"
                required
             class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-violet-400 focus:ring-4 focus:ring-violet-100 disabled:bg-slate-100">
                <option value="">— Pilih dosen —</option>

                @foreach ($dosen as $dsn)
                    <option
                        value="{{ $dsn->id_dosen }}"
                        {{ old('id_dosen_baru') == $dsn->id_dosen ? 'selected' : '' }}
                    >
                        {{ $dsn->nama }} — {{ $dsn->nip }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-5 space-y-2">
            <label for="catatan_prodi" class="mb-1 block text-xs font-bold uppercase tracking-[.09em] text-slate-600">
                Catatan Prodi
            </label>

            <textarea
                id="catatan_prodi"
                name="catatan_prodi"
                rows="4"
                maxlength="1000"
                placeholder="Catatan tambahan dari Prodi untuk mahasiswa..."
             class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-violet-400 focus:ring-4 focus:ring-violet-100 disabled:bg-slate-100 min-h-30 resize-y">{{ old('catatan_prodi') }}</textarea>
        </div>

        <div class="mt-6 flex flex-wrap items-center gap-3">
            <button class="inline-flex min-h-10 items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-center text-sm font-semibold transition-all duration-200 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-violet-200 disabled:cursor-not-allowed disabled:opacity-60 border border-violet-700 bg-violet-700 text-white shadow-[0_6px_18px_-9px_rgba(109,40,217,.8)] hover:-translate-y-0.5 hover:bg-violet-800 active:translate-y-0" type="submit">
                Setujui & Ganti Dosen
            </button>

            <a
                class="inline-flex min-h-10 items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-center text-sm font-semibold transition-all duration-200 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-violet-200 disabled:cursor-not-allowed disabled:opacity-60 border border-slate-200 bg-white text-slate-700 hover:border-violet-300 hover:bg-violet-50 hover:text-violet-800"
                href="{{ route('admin.bimbingan.pengajuan_ganti') }}"
            >
                Batal
            </a>
        </div>
    </form>
</div>

<div class="rounded-[24px] border border-slate-200/80 bg-white p-5 shadow-[0_12px_38px_-26px_rgba(32,29,69,.32)] sm:p-7">
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 pb-5">
        <h3 class="text-lg font-extrabold tracking-tight text-slate-900">Tolak Pengajuan</h3>
    </div>

    <form
        method="POST"
        action="{{ route(
            'admin.bimbingan.pengajuan_ganti.tolak',
            $pengajuan->id_pengajuan
        ) }}"
        onsubmit="return confirm('Tolak pengajuan pergantian dosen ini?');"
    >
        @csrf
        @method('PUT')

        <div class="mb-5 space-y-2">
            <label for="catatan_tolak" class="mb-1 block text-xs font-bold uppercase tracking-[.09em] text-slate-600">
                Alasan Penolakan <span class="ml-1 text-rose-500">*</span>
            </label>

            <textarea
                id="catatan_tolak"
                name="catatan_prodi"
                rows="4"
                maxlength="1000"
                placeholder="Jelaskan alasan pengajuan ditolak..."
                required
             class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-violet-400 focus:ring-4 focus:ring-violet-100 disabled:bg-slate-100 min-h-30 resize-y"></textarea>
        </div>

        <button class="inline-flex min-h-10 items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-center text-sm font-semibold transition-all duration-200 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-violet-200 disabled:cursor-not-allowed disabled:opacity-60 border border-slate-200 bg-white text-slate-700 hover:border-violet-300 hover:bg-violet-50 hover:text-violet-800" type="submit">
            Tolak Pengajuan
        </button>
    </form>
</div>

@endsection