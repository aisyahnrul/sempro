@extends('layouts.app')

@section('title', 'Detail Permohonan Pergantian')
@section('page-title', 'Keputusan Pergantian Pembimbing')
@section('page-subtitle', 'Tinjau alasan mahasiswa dan tetapkan keputusan pergantian.')

@section('content')
<div class="mx-auto max-w-6xl space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <a href="{{ route('kaprodi.pergantian.index') }}"
               class="inline-flex items-center gap-2 text-xs font-semibold text-brand-700 transition hover:text-brand-900">
                <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6"/>
                </svg>
                Kembali ke daftar permohonan
            </a>
            <h2 class="mt-4 text-xl font-semibold text-brand-900 sm:text-xl">Detail Permohonan</h2>
            <p class="mt-2 text-sm leading-6 text-slate-500">Periksa informasi sebelum memberikan keputusan akademik.</p>
        </div>
        <div>
            @if($pengajuan->status === 'Diajukan')
                <span class="inline-flex items-center gap-2 rounded-md bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-200">
                    Menunggu Keputusan
                </span>
            @elseif($pengajuan->status === 'Disetujui')
                <span class="inline-flex items-center gap-2 rounded-md bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200">
                    Disetujui
                </span>
            @elseif($pengajuan->status === 'Ditolak')
                <span class="inline-flex items-center gap-2 rounded-md bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-700 ring-1 ring-inset ring-rose-200">
                    Ditolak
                </span>
            @else
                <span class="rounded-md bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-600">{{ $pengajuan->status }}</span>
            @endif
        </div>
    </div>

    @if($errors->any())
        <div role="alert" class="rounded-md border border-rose-200 bg-rose-50 px-5 py-4 text-sm text-rose-800">
            <p class="font-semibold">Keputusan belum tersimpan. Periksa hal berikut:</p>
            <ul class="mt-2 list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_minmax(320px,420px)]">
        {{-- INFORMASI PERMOHONAN --}}
        <div class="space-y-6">
            <section class="overflow-hidden rounded-md border border-slate-200 bg-white">
                <div class="border-b border-slate-100 px-6 py-5">
                    <p class="text-xs font-semibold text-brand-600">Data Mahasiswa</p>
                    <h3 class="mt-2 text-lg font-semibold text-brand-900">{{ $pengajuan->mahasiswa?->nama ?? 'Mahasiswa tidak ditemukan' }}</h3>
                    <p class="mt-1 text-xs text-slate-500">NIM {{ $pengajuan->mahasiswa?->nim ?? '-' }}</p>
                </div>
                <dl class="divide-y divide-slate-100 px-5 py-2">
                    <div class="grid gap-2 py-3 sm:grid-cols-2 sm:items-start">
                        <dt class="text-xs font-semibold text-slate-500">Dosen Pembimbing Saat Pengajuan</dt>
                        <dd class="text-sm font-semibold text-slate-800">{{ $pengajuan->dosenSaatIni?->nama ?? '-' }}</dd>
                    </div>
                    <div class="grid gap-2 py-3 sm:grid-cols-2 sm:items-start">
                        <dt class="text-xs font-semibold text-slate-500">Tanggal Pengajuan</dt>
                        <dd class="text-sm font-semibold text-slate-800">{{ $pengajuan->created_at?->format('d M Y, H:i') ?? '-' }}</dd>
                    </div>
                    <div class="grid gap-2 py-3 sm:grid-cols-2 sm:items-start">
                    <dt class="text-xs font-semibold text-slate-500">
                        Sumber Pengajuan
                    </dt>
                    <dd class="text-sm font-semibold text-slate-800">
                        {{ $pengajuan->sumber === 'admin' ? 'Admin' : 'Mahasiswa' }}
                    </dd>
                    </div>               
                    @if($pengajuan->status === 'Disetujui')
                        <div class="grid gap-2 py-3 sm:grid-cols-2 sm:items-start">
                        <dt class="text-xs font-semibold text-slate-500">Dosen Pengganti yang Disetujui</dt>
                            <dd class="text-sm font-semibold text-emerald-700">{{ $pengajuan->dosenBaru?->nama ?? '-' }}</dd>
                        </div>
                    @endif
                </dl>
            </section>

            <section class="rounded-md border border-slate-200 bg-white px-6 py-6">
                <p class="text-xs font-semibold text-brand-600">Alasan Pengajuan</p>
                <h3 class="mt-2 text-base font-semibold text-brand-900">Dasar Permohonan Pergantian</h3>
                <div class="mt-4 whitespace-pre-line break-words rounded-md border border-slate-100 bg-slate-50 p-5 text-sm leading-7 text-slate-700">{{ $pengajuan->alasan }}</div>
            </section>

            @if($pengajuan->status !== 'Diajukan')
                <section class="rounded-md border border-slate-200 bg-white px-6 py-6">
                    <p class="text-xs font-semibold text-brand-600">Hasil Keputusan</p>
                    <h3 class="mt-2 text-base font-semibold text-brand-900">{{ $pengajuan->status }}</h3>
                    <p class="mt-3 text-xs text-slate-500">Waktu keputusan: {{ $pengajuan->reviewed_at?->format('d M Y, H:i') ?? '-' }}</p>
                    <p class="mt-4 whitespace-pre-line break-words rounded-md bg-slate-50 p-4 text-sm leading-7 text-slate-700">{{ $pengajuan->catatan_prodi ?: 'Tidak ada catatan tambahan.' }}</p>
                </section>
            @endif
        </div>

        {{-- PANEL KEPUTUSAN KAPRODI --}}
        <div class="space-y-5">
            @if($pengajuan->status === 'Diajukan')
                <section class="rounded-md border border-brand-200 bg-white p-6">
                    <div class="flex items-center gap-3">
                        <div>
                        <h3 class="text-base font-semibold text-brand-900">Setujui Permohonan</h3>
                        </div>
                    </div>
                    <p class="mt-4 text-xs leading-6 text-slate-500">Pilih dosen pengganti. Penugasan dan riwayat pembimbing akan diperbarui setelah disetujui.</p>
                    <form method="POST" action="{{ route('kaprodi.pergantian.setujui', $pengajuan->id_pengajuan) }}" class="mt-5 space-y-4">
                        @csrf
                        @method('PUT')
                        <div>
                            <label for="id_dosen_baru" class="mb-2 block text-xs font-semibold text-slate-700">Dosen Pengganti <span class="text-rose-500">*</span></label>
                            <select id="id_dosen_baru" name="id_dosen_baru" required
                                    class="w-full rounded-md border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                                <option value="">-- Pilih dosen pengganti --</option>
                                @foreach($dosen as $d)
                                    <option value="{{ $d->id_dosen }}"
                                            @selected(old('id_dosen_baru') == $d->id_dosen)
                                            @disabled($d->bimbingan_count >= $d->max_bimbingan)>
                                        {{ $d->nama }} ({{ $d->bimbingan_count }}/{{ $d->max_bimbingan }} bimbingan{{ $d->bimbingan_count >= $d->max_bimbingan ? ' - penuh' : '' }})
                                    </option>
                                @endforeach
                            </select>
                            <p class="mt-2 text-xs leading-5 text-slate-500">Pilihan dosen sesuai program studi. Kapasitas akan diperiksa ulang oleh sistem saat persetujuan.</p>
                            @if($dosen->isEmpty())
                                <p class="mt-2 text-xs font-semibold text-amber-700">Belum ada dosen pengganti yang tersedia dalam daftar.</p>
                            @endif
                        </div>
                        <div>
                            <label for="catatan_setuju" class="mb-2 block text-xs font-semibold text-slate-700">Catatan Kaprodi <span class="font-normal text-slate-400">(opsional)</span></label>
                            <textarea id="catatan_setuju" name="catatan_prodi" rows="3" maxlength="1000" placeholder="Tambahkan catatan keputusan, jika diperlukan..."
                                      class="w-full resize-y rounded-md border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-brand-500 focus:ring-2 focus:ring-brand-100">{{ old('catatan_prodi') }}</textarea>
                        </div>
                        <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-md bg-brand-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-brand-800">
                            Setujui dan Ganti Pembimbing
                        </button>
                    </form>
                </section>

                <section class="rounded-md border border-rose-200 bg-white p-6">
                    <div class="flex items-center gap-3">
                        <div>
                            <h3 class="text-base font-semibold text-brand-900">Tolak Permohonan</h3>
                        </div>
                    </div>
                    <p class="mt-4 text-xs leading-6 text-slate-500">Jika ditolak, pembimbing aktif tidak berubah. Alasan penolakan wajib diisi.</p>
                    <form method="POST" action="{{ route('kaprodi.pergantian.tolak', $pengajuan->id_pengajuan) }}" class="mt-5 space-y-4">
                        @csrf
                        @method('PUT')
                        <div>
                            <label for="catatan_tolak" class="mb-2 block text-xs font-semibold text-slate-700">Alasan Penolakan <span class="text-rose-500">*</span></label>
                            <textarea id="catatan_tolak" name="catatan_prodi" rows="3" maxlength="1000" required placeholder="Jelaskan alasan permohonan ditolak..."
                                      class="w-full resize-y rounded-md border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-rose-400 focus:ring-2 focus:ring-rose-100">{{ old('catatan_prodi') }}</textarea>
                        </div>
                        <button type="submit" class="inline-flex w-full items-center justify-center rounded-md border border-rose-200 bg-rose-50 px-5 py-3 text-sm font-semibold text-rose-700 transition hover:bg-rose-100">
                            Tolak Permohonan
                        </button>
                    </form>
                </section>
            @else
                <section class="rounded-md border border-slate-200 bg-white p-6">
                    <div class="flex size-12 items-center justify-center rounded-md bg-emerald-50 text-emerald-600">
                        <svg class="size-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
                        </svg>
                    </div>
                    <h3 class="mt-4 text-base font-semibold text-brand-900">Permohonan Sudah Diputuskan</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-500">Keputusan tercatat sebagai <strong>{{ $pengajuan->status }}</strong>. Formulir keputusan tidak ditampilkan ulang.</p>
                    <a href="{{ route('kaprodi.pergantian.index') }}" class="mt-5 inline-flex items-center gap-2 text-xs font-semibold text-brand-700 hover:text-brand-900">Kembali ke daftar <span aria-hidden="true">&rarr;</span></a>
                </section>
            @endif
            <div class="rounded-md border border-brand-100 bg-brand-50/70 px-5 py-4 text-xs leading-6 text-brand-900">
                <p class="font-semibold">Ketentuan SIPOLAR</p>
                <p class="mt-1">Pergantian pembimbing hanya dapat diproses sebelum proposal mendapat ACC. Sistem memeriksa kembali status proposal saat keputusan disimpan.</p>
            </div>
        </div>
    </div>
</div>
@endsection
