@extends('layouts.app')

@section('title', 'Detail Permohonan Pergantian')
@section('page-title', 'Keputusan Pergantian Pembimbing')
@section('page-subtitle', 'Tinjau alasan mahasiswa dan tetapkan keputusan pergantian.')

@section('content')
<div class="mx-auto max-w-6xl space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <a href="{{ route('kaprodi.pergantian.index') }}"
               class="inline-flex items-center gap-2 text-xs font-extrabold text-violet-700 transition hover:text-violet-900">
                <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6"/>
                </svg>
                Kembali ke daftar permohonan
            </a>
            <h2 class="mt-4 text-2xl font-extrabold tracking-tight text-[#302258] sm:text-3xl">Detail Permohonan</h2>
            <p class="mt-2 text-sm leading-6 text-slate-500">Periksa informasi sebelum memberikan keputusan akademik.</p>
        </div>
        <div>
            @if($pengajuan->status === 'Diajukan')
                <span class="inline-flex items-center gap-2 rounded-full bg-amber-50 px-3 py-2 text-xs font-extrabold text-amber-700 ring-1 ring-inset ring-amber-200">
                    <span class="size-2 rounded-full bg-amber-500"></span>Menunggu Keputusan
                </span>
            @elseif($pengajuan->status === 'Disetujui')
                <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-2 text-xs font-extrabold text-emerald-700 ring-1 ring-inset ring-emerald-200">
                    <span class="size-2 rounded-full bg-emerald-500"></span>Disetujui
                </span>
            @elseif($pengajuan->status === 'Ditolak')
                <span class="inline-flex items-center gap-2 rounded-full bg-rose-50 px-3 py-2 text-xs font-extrabold text-rose-700 ring-1 ring-inset ring-rose-200">
                    <span class="size-2 rounded-full bg-rose-500"></span>Ditolak
                </span>
            @else
                <span class="rounded-full bg-slate-100 px-3 py-2 text-xs font-bold text-slate-600">{{ $pengajuan->status }}</span>
            @endif
        </div>
    </div>

    @if($errors->any())
        <div role="alert" class="rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm text-rose-800">
            <p class="font-extrabold">Keputusan belum tersimpan. Periksa hal berikut:</p>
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
            <section class="overflow-hidden rounded-[24px] border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-6 py-5">
                    <p class="text-[11px] font-extrabold uppercase tracking-[.12em] text-violet-600">Data Mahasiswa</p>
                    <h3 class="mt-2 text-lg font-extrabold text-[#302258]">{{ $pengajuan->mahasiswa?->nama ?? 'Mahasiswa tidak ditemukan' }}</h3>
                    <p class="mt-1 text-xs text-slate-500">NIM {{ $pengajuan->mahasiswa?->nim ?? '-' }}</p>
                </div>
                <dl class="grid gap-5 px-6 py-6 sm:grid-cols-2">
                    <div>
                        <dt class="text-xs font-semibold text-slate-500">Dosen Pembimbing Saat Pengajuan</dt>
                        <dd class="mt-2 text-sm font-bold text-slate-800">{{ $pengajuan->dosenSaatIni?->nama ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold text-slate-500">Tanggal Pengajuan</dt>
                        <dd class="mt-2 text-sm font-bold text-slate-800">{{ $pengajuan->created_at?->format('d M Y, H:i') ?? '-' }}</dd>
                    </div>
                    @if($pengajuan->status === 'Disetujui')
                        <div class="sm:col-span-2">
                            <dt class="text-xs font-semibold text-slate-500">Dosen Pengganti yang Disetujui</dt>
                            <dd class="mt-2 text-sm font-bold text-emerald-700">{{ $pengajuan->dosenBaru?->nama ?? '-' }}</dd>
                        </div>
                    @endif
                </dl>
            </section>

            <section class="rounded-[24px] border border-slate-200 bg-white px-6 py-6 shadow-sm">
                <p class="text-[11px] font-extrabold uppercase tracking-[.12em] text-violet-600">Alasan Mahasiswa</p>
                <h3 class="mt-2 text-base font-extrabold text-[#302258]">Dasar Permohonan Pergantian</h3>
                <div class="mt-4 whitespace-pre-line break-words rounded-2xl border border-slate-100 bg-[#F8F7FC] p-5 text-sm leading-7 text-slate-700">{{ $pengajuan->alasan }}</div>
            </section>

            @if($pengajuan->status !== 'Diajukan')
                <section class="rounded-[24px] border border-slate-200 bg-white px-6 py-6 shadow-sm">
                    <p class="text-[11px] font-extrabold uppercase tracking-[.12em] text-violet-600">Hasil Keputusan</p>
                    <h3 class="mt-2 text-base font-extrabold text-[#302258]">{{ $pengajuan->status }}</h3>
                    <p class="mt-3 text-xs text-slate-500">Waktu keputusan: {{ $pengajuan->reviewed_at?->format('d M Y, H:i') ?? '-' }}</p>
                    <p class="mt-4 whitespace-pre-line break-words rounded-2xl bg-slate-50 p-4 text-sm leading-7 text-slate-700">{{ $pengajuan->catatan_prodi ?: 'Tidak ada catatan tambahan.' }}</p>
                </section>
            @endif
        </div>

        {{-- PANEL KEPUTUSAN KAPRODI --}}
        <div class="space-y-5">
            @if($pengajuan->status === 'Diajukan')
                <section class="rounded-[24px] border border-violet-200 bg-white p-6 shadow-sm">
                    <div class="flex items-center gap-3">
                        <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-violet-100 text-violet-700">
                            <svg class="size-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
                            </svg>
                        </span>
                        <div>
                            <p class="text-[11px] font-extrabold uppercase tracking-[.1em] text-violet-600">Opsi 1</p>
                            <h3 class="text-base font-extrabold text-[#302258]">Setujui Permohonan</h3>
                        </div>
                    </div>
                    <p class="mt-4 text-xs leading-6 text-slate-500">Pilih dosen pengganti. Penugasan dan riwayat pembimbing akan diperbarui setelah disetujui.</p>
                    <form method="POST" action="{{ route('kaprodi.pergantian.setujui', $pengajuan->id_pengajuan) }}" class="mt-5 space-y-4">
                        @csrf
                        @method('PUT')
                        <div>
                            <label for="id_dosen_baru" class="mb-2 block text-xs font-extrabold text-slate-700">Dosen Pengganti <span class="text-rose-500">*</span></label>
                            <select id="id_dosen_baru" name="id_dosen_baru" required
                                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-violet-500 focus:ring-4 focus:ring-violet-100">
                                <option value="">-- Pilih dosen pengganti --</option>
                                @foreach($dosen as $d)
                                    <option value="{{ $d->id_dosen }}"
                                            @selected(old('id_dosen_baru') == $d->id_dosen)
                                            @disabled($d->bimbingan_count >= $d->max_bimbingan)>
                                        {{ $d->nama }} ({{ $d->bimbingan_count }}/{{ $d->max_bimbingan }} bimbingan{{ $d->bimbingan_count >= $d->max_bimbingan ? ' - penuh' : '' }})
                                    </option>
                                @endforeach
                            </select>
                            <p class="mt-2 text-[11px] leading-5 text-slate-500">Pilihan dosen sesuai program studi. Kapasitas akan diperiksa ulang oleh sistem saat persetujuan.</p>
                            @if($dosen->isEmpty())
                                <p class="mt-2 text-xs font-semibold text-amber-700">Belum ada dosen pengganti yang tersedia dalam daftar.</p>
                            @endif
                        </div>
                        <div>
                            <label for="catatan_setuju" class="mb-2 block text-xs font-extrabold text-slate-700">Catatan Kaprodi <span class="font-normal text-slate-400">(opsional)</span></label>
                            <textarea id="catatan_setuju" name="catatan_prodi" rows="3" maxlength="1000" placeholder="Tambahkan catatan keputusan, jika diperlukan..."
                                      class="w-full resize-y rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-violet-500 focus:ring-4 focus:ring-violet-100">{{ old('catatan_prodi') }}</textarea>
                        </div>
                        <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-violet-700 px-5 py-3 text-sm font-extrabold text-white shadow-[0_10px_20px_-12px_rgba(109,40,217,.8)] transition hover:bg-violet-800">
                            Setujui dan Ganti Pembimbing
                        </button>
                    </form>
                </section>

                <section class="rounded-[24px] border border-rose-200 bg-white p-6 shadow-sm">
                    <div class="flex items-center gap-3">
                        <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-rose-50 text-rose-600">
                            <svg class="size-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6 6 18"/>
                            </svg>
                        </span>
                        <div>
                            <p class="text-[11px] font-extrabold uppercase tracking-[.1em] text-rose-600">Opsi 2</p>
                            <h3 class="text-base font-extrabold text-[#302258]">Tolak Permohonan</h3>
                        </div>
                    </div>
                    <p class="mt-4 text-xs leading-6 text-slate-500">Jika ditolak, pembimbing aktif tidak berubah. Alasan penolakan wajib diisi.</p>
                    <form method="POST" action="{{ route('kaprodi.pergantian.tolak', $pengajuan->id_pengajuan) }}" class="mt-5 space-y-4">
                        @csrf
                        @method('PUT')
                        <div>
                            <label for="catatan_tolak" class="mb-2 block text-xs font-extrabold text-slate-700">Alasan Penolakan <span class="text-rose-500">*</span></label>
                            <textarea id="catatan_tolak" name="catatan_prodi" rows="3" maxlength="1000" required placeholder="Jelaskan alasan permohonan ditolak..."
                                      class="w-full resize-y rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-rose-400 focus:ring-4 focus:ring-rose-100">{{ old('catatan_prodi') }}</textarea>
                        </div>
                        <button type="submit" class="inline-flex w-full items-center justify-center rounded-xl border border-rose-200 bg-rose-50 px-5 py-3 text-sm font-extrabold text-rose-700 transition hover:bg-rose-100">
                            Tolak Permohonan
                        </button>
                    </form>
                </section>
            @else
                <section class="rounded-[24px] border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex size-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <svg class="size-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
                        </svg>
                    </div>
                    <h3 class="mt-4 text-base font-extrabold text-[#302258]">Permohonan Sudah Diputuskan</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-500">Keputusan tercatat sebagai <strong>{{ $pengajuan->status }}</strong>. Formulir keputusan tidak ditampilkan ulang.</p>
                    <a href="{{ route('kaprodi.pergantian.index') }}" class="mt-5 inline-flex items-center gap-2 text-xs font-extrabold text-violet-700 hover:text-violet-900">Kembali ke daftar <span aria-hidden="true">&rarr;</span></a>
                </section>
            @endif
            <div class="rounded-2xl border border-violet-100 bg-violet-50/70 px-5 py-4 text-xs leading-6 text-violet-900">
                <p class="font-extrabold">Ketentuan SIPOLAR V2</p>
                <p class="mt-1">Pergantian pembimbing hanya dapat diproses sebelum proposal mendapat ACC. Sistem memeriksa kembali status proposal saat keputusan disimpan.</p>
            </div>
        </div>
    </div>
</div>
@endsection
