@extends('layouts.app')
@section('title', 'Status Pengajuan')
@section('page-title', 'Status Pengajuan Saya')
@section('page-subtitle', 'Pantau perkembangan proposal dan aktivitas terbaru pembimbing.')

@section('content')
@if (!$proposal)
    <section class="rounded-[26px] border border-dashed border-violet-200 bg-white px-6 py-16 text-center shadow-sm">
        <div class="mx-auto mb-5 flex size-14 items-center justify-center rounded-2xl bg-violet-100 text-2xl text-violet-700">✦</div>
        <h2 class="text-xl font-extrabold text-slate-900">Belum ada pengajuan proposal</h2>
        <p class="mx-auto mt-3 max-w-md text-sm leading-7 text-slate-500">Mulai dengan mengajukan judul dan berkas proposal untuk direview dosen pembimbing.</p>
        <a href="{{ route('mahasiswa.proposal.create') }}" class="mt-6 inline-flex items-center justify-center rounded-xl bg-violet-700 px-5 py-3 text-sm font-bold text-white transition hover:bg-violet-800">Ajukan proposal <span class="ml-2" aria-hidden="true">↗</span></a>
    </section>
@else
    @php
        // Siklus revisi tidak dianggap milestone baru: tetap berada pada tahap Review & Revisi.
        $status = $proposal->status;
        $stepIndex = match ($status) {
            'Diajukan' => 0,
            'Ditinjau', 'Revisi', 'Ditinjau Ulang' => 1,
            'Disetujui' => 2,
            'Terjadwal' => 3,
            default => 0,
        };
        $steps = [
            ['title' => 'Pengajuan diterima', 'desc' => 'Berkas proposal berhasil dikirim'],
            ['title' => 'Review & revisi', 'desc' => 'Pemeriksaan dan perbaikan proposal'],
            ['title' => 'Persetujuan dosen', 'desc' => 'Proposal dinyatakan layak'],
            ['title' => 'Penjadwalan sempro', 'desc' => 'Jadwal seminar ditetapkan Prodi'],
        ];
        $statusTitle = match ($status) {
            'Diajukan' => 'Proposal berhasil diajukan',
            'Ditinjau' => 'Proposal sedang diperiksa',
            'Revisi' => 'Ada revisi yang perlu dikerjakan',
            'Ditinjau Ulang' => 'Hasil revisi sedang ditinjau',
            'Disetujui' => 'Proposal sudah disetujui',
            'Terjadwal' => 'Seminar proposal sudah dijadwalkan',
            default => 'Perkembangan proposal',
        };
        $statusDetail = match ($status) {
            'Diajukan' => 'Pengajuan masuk. Selanjutnya dosen pembimbing akan memeriksa berkasmu.',
            'Ditinjau' => 'Dosen pembimbing sedang melakukan pemeriksaan terhadap proposal.',
            'Revisi' => 'Buka catatan dosen, perbaiki dokumen, lalu unggah hasil revisimu.',
            'Ditinjau Ulang' => 'Berkas revisi sudah terkirim. Tunggu keputusan berikutnya dari dosen pembimbing.',
            'Disetujui' => 'Proposal mendapatkan ACC dosen. Selanjutnya Prodi akan menentukan jadwal sempro.',
            'Terjadwal' => 'Jadwal seminar telah diterbitkan. Periksa tanggal, waktu, dan ruang pelaksanaan.',
            default => 'Periksa catatan serta riwayat untuk mengetahui perkembangan terbaru.',
        };
        $histori = $proposal->statusHistori->sortByDesc('changed_at')->values();
        $terakhir = $histori->first();
        $versiTerbaru = $proposal->proposalVer->sortByDesc('versi')->first();
        $pembimbing = $proposal->mahasiswa?->bimbingan?->first()?->dosen?->nama ?? 'Belum ditentukan';
    @endphp

    {{-- HEADER: identitas proposal --}}
    <section class="mb-5 overflow-hidden rounded-[24px] border border-slate-200 bg-white px-5 py-5 shadow-sm sm:px-7">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div class="min-w-0">
                <div class="mb-2 flex flex-wrap items-center gap-2">
                    <span class="text-[10px] font-extrabold uppercase tracking-[.18em] text-violet-700">Proposal aktif</span>
                    <span class="text-slate-300">/</span>
                    <span class="text-xs text-slate-500">NIM {{ $proposal->mahasiswa->nim }}</span>
                </div>
                <h2 class="max-w-3xl text-xl font-extrabold tracking-tight text-[#302258] sm:text-2xl">{{ $proposal->judul }}</h2>
                <p class="mt-1 text-xs text-slate-500">Pembimbing: {{ $pembimbing }}</p>
            </div>
            @include('partials.status-badge', ['status' => $status])
        </div>
    </section>

    <div class="grid gap-5 xl:grid-cols-[minmax(0,1fr)_minmax(300px,.85fr)]">
        {{-- TRACKING UTAMA: timeline vertikal ringkas, bukan 4 kotak --}}
        <section class="rounded-[24px] border border-slate-200 bg-white p-5 shadow-sm sm:p-7" aria-label="Tahapan pengajuan">
            <div class="mb-6 flex items-start justify-between gap-3">
                <div>
                    <p class="text-[10px] font-extrabold uppercase tracking-[.16em] text-violet-600">Alur pengajuan</p>
                    <h3 class="mt-1 text-lg font-extrabold text-slate-900">Perjalanan proposal</h3>
                    <p class="mt-1 text-xs text-slate-500">Progres diperbarui sesuai status yang tersimpan di sistem.</p>
                </div>
                <span class="shrink-0 rounded-full bg-violet-50 px-3 py-1.5 text-xs font-bold text-violet-700">Tahap {{ $stepIndex + 1 }}/4</span>
            </div>

            <ol class="relative ml-3 border-l-2 border-slate-200">
                @foreach ($steps as $i => $step)
                    @php
                        $completed = $i < $stepIndex;
                        $active = $i === $stepIndex;
                        $revisionActive = $active && $status === 'Revisi';
                    @endphp
                    <li class="relative pl-8 {{ $loop->last ? 'pb-0' : 'pb-7' }}">
                        <span class="absolute -left-[17px] top-0 flex size-8 items-center justify-center rounded-full border-[3px] border-white text-xs font-extrabold shadow-sm {{ $completed ? 'bg-emerald-500 text-white' : ($revisionActive ? 'bg-amber-500 text-white' : ($active ? 'bg-violet-700 text-white' : 'bg-slate-100 text-slate-400')) }}" @if($active) aria-current="step" @endif>
                            @if ($completed)
                                <span aria-hidden="true">✓</span>
                            @else
                                {{ $i + 1 }}
                            @endif
                        </span>
                        <div class="flex flex-wrap items-start justify-between gap-x-3 gap-y-1">
                            <div>
                                <h4 class="text-sm font-extrabold {{ $active ? 'text-violet-800' : ($completed ? 'text-slate-800' : 'text-slate-400') }}">{{ $step['title'] }}</h4>
                                <p class="mt-1 text-xs leading-5 {{ $i > $stepIndex ? 'text-slate-400' : 'text-slate-500' }}">{{ $step['desc'] }}</p>
                            </div>
                            @if ($active)
                                <span class="inline-flex items-center gap-1.5 rounded-full {{ $revisionActive ? 'bg-amber-50 text-amber-700' : 'bg-violet-50 text-violet-700' }} px-2.5 py-1 text-[10px] font-bold">
                                    <span class="relative flex size-2">
                                        <span class="absolute inline-flex size-full animate-ping rounded-full {{ $revisionActive ? 'bg-amber-400' : 'bg-violet-400' }} opacity-50"></span>
                                        <span class="relative inline-flex size-2 rounded-full {{ $revisionActive ? 'bg-amber-500' : 'bg-violet-600' }}"></span>
                                    </span>
                                    Saat ini
                                </span>
                            @elseif ($completed)
                                <span class="text-[10px] font-semibold text-emerald-600">Selesai</span>
                            @else
                                <span class="text-[10px] font-semibold text-slate-400">Menunggu</span>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ol>
        </section>

        {{-- KEADAAN TERKINI DAN TINDAKAN --}}
        <section class="flex flex-col rounded-[24px] border border-violet-200 bg-gradient-to-br from-violet-50 via-white to-white p-5 shadow-sm sm:p-7" aria-label="Informasi status terkini">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div class="flex items-center gap-2 text-[10px] font-extrabold uppercase tracking-[.15em] text-violet-700">
                    <span class="size-2 rounded-full {{ $status === 'Revisi' ? 'bg-amber-500' : 'bg-violet-500' }}"></span>
                    Status terkini
                </div>
                <a href="{{ route('mahasiswa.proposal.index') }}" class="text-xs font-bold text-violet-700 underline-offset-4 hover:underline" title="Muat ulang untuk mengambil status terbaru">↻ Perbarui</a>
            </div>
            <h3 class="mt-5 text-xl font-extrabold leading-snug tracking-tight text-[#302258] sm:text-2xl">{{ $statusTitle }}</h3>
            <p class="mt-3 text-sm leading-7 text-slate-600">{{ $statusDetail }}</p>
            <div class="mt-6 flex flex-wrap gap-2">
                @if ($status === 'Revisi')
                    <a href="{{ route('mahasiswa.proposal.revisi') }}" class="inline-flex items-center justify-center rounded-xl bg-amber-600 px-4 py-2.5 text-xs font-bold text-white transition hover:bg-amber-700">Lihat catatan & unggah revisi ↗</a>
                @elseif ($status === 'Terjadwal')
                    <a href="{{ route('mahasiswa.jadwal.index') }}" class="inline-flex items-center justify-center rounded-xl bg-violet-700 px-4 py-2.5 text-xs font-bold text-white transition hover:bg-violet-800">Lihat jadwal sempro ↗</a>
                @else
                    <a href="{{ route('mahasiswa.proposal.revisi') }}" class="inline-flex items-center justify-center rounded-xl border border-violet-200 bg-white px-4 py-2.5 text-xs font-bold text-violet-700 transition hover:bg-violet-50">Lihat dokumen & riwayat ↗</a>
                @endif
            </div>
            <div class="mt-auto grid grid-cols-2 gap-3 border-t border-violet-100 pt-5 sm:mt-8">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Versi terbaru</p>
                    <p class="mt-1 text-sm font-extrabold text-slate-800">{{ $versiTerbaru ? 'Versi '.$versiTerbaru->versi : 'Belum ada' }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Update terakhir</p>
                    <p class="mt-1 text-sm font-extrabold text-slate-800">{{ $terakhir?->changed_at?->format('d M Y, H:i') ?? '-' }}</p>
                </div>
            </div>
        </section>
    </div>

    {{-- RIWAYAT RIIL DARI DATABASE, BUKAN PROGRES REVISI YANG DIREKAYASA --}}
    <section class="mt-5 rounded-[24px] border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[10px] font-extrabold uppercase tracking-[.16em] text-violet-600">Jejak aktivitas</p>
                <h3 class="mt-1 text-lg font-extrabold text-slate-900">Riwayat pengajuan</h3>
            </div>
            <span class="rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-600">{{ $histori->count() }} aktivitas</span>
        </div>

        @if ($histori->isNotEmpty())
            <div class="mt-5 space-y-0">
                @foreach ($histori->take(3) as $aktivitas)
                    <div class="flex gap-3 border-b border-slate-100 py-3 last:border-0">
                        <span class="mt-1.5 size-2 shrink-0 rounded-full {{ $loop->first ? 'bg-violet-600' : 'bg-slate-300' }}"></span>
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-baseline justify-between gap-2">
                                <p class="text-sm font-bold text-slate-800">{{ $aktivitas->status }}</p>
                                <time class="text-xs text-slate-400">{{ $aktivitas->changed_at?->format('d M Y, H:i') }}</time>
                            </div>
                            @if ($aktivitas->note)
                                <p class="mt-1 text-xs leading-6 text-slate-500">{{ $aktivitas->note }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
            @if ($histori->count() > 3)
                <details class="group mt-3 rounded-xl bg-slate-50 p-4">
                    <summary class="cursor-pointer text-xs font-bold text-violet-700 focus-visible:outline-2 focus-visible:outline-violet-500">Lihat {{ $histori->count() - 3 }} aktivitas sebelumnya <span class="inline-block transition-transform group-open:rotate-180">⌄</span></summary>
                    <div class="mt-4 space-y-4">
                        @foreach ($histori->slice(3) as $aktivitas)
                            <div class="border-l-2 border-violet-200 pl-3">
                                <div class="flex flex-wrap items-baseline justify-between gap-2">
                                    <p class="text-xs font-bold text-slate-700">{{ $aktivitas->status }}</p>
                                    <time class="text-[11px] text-slate-400">{{ $aktivitas->changed_at?->format('d M Y, H:i') }}</time>
                                </div>
                                @if($aktivitas->note)<p class="mt-1 text-xs leading-5 text-slate-500">{{ $aktivitas->note }}</p>@endif
                            </div>
                        @endforeach
                    </div>
                </details>
            @endif
        @else
            <p class="mt-4 rounded-xl bg-slate-50 p-4 text-sm text-slate-500">Riwayat status belum tersedia.</p>
        @endif
    </section>
@endif
@endsection
