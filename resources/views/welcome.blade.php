<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#302445">
    <title>SIPOLAR — Sistem Pengajuan Proposal Seminar Proposal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-canvas font-sans text-ink antialiased">
    <header id="beranda" class="border-b border-line bg-white">
        <div class="mx-auto flex min-h-[72px] max-w-7xl items-center justify-between gap-4 px-5 sm:px-8">
            <a href="{{ url('/') }}" class="text-xl font-semibold tracking-wide text-brand-900" aria-label="SIPOLAR - Beranda">SIPOLAR</a>
            <a href="{{ route('login') }}" class="rounded-md bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-700 focus-visible:ring-2 focus-visible:ring-brand-400">Masuk Sistem</a>
        </div>
    </header>

    <main>
        <section id="landing-hero" class="relative min-h-0! overflow-hidden border-b border-brand-800 bg-brand-900 text-white">
            <div class="mx-auto grid max-w-7xl items-center gap-10 px-5 py-12 sm:px-8 sm:py-14 lg:grid-cols-[minmax(0,1fr)_240px] lg:gap-14 xl:grid-cols-[minmax(0,1fr)_300px]">
                <div class="min-w-0">
                    <p class="mb-4 flex items-center gap-3 text-xs font-medium tracking-wide text-brand-200 sm:text-sm">
                        <span class="h-px w-7 shrink-0 bg-brand-300" aria-hidden="true"></span>
                        Sistem Internal Program Studi
                    </p>
                    <h1 class="max-w-3xl text-3xl font-semibold leading-tight tracking-tight sm:text-4xl">Sistem Pengajuan Proposal Seminar Proposal</h1>
                    <p class="mt-4 max-w-2xl text-sm leading-7 text-brand-100 sm:text-base">
                        SIPOLAR mendukung proses pengajuan proposal, review dan revisi oleh dosen pembimbing, persetujuan, hingga penjadwalan seminar proposal.
                    </p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('login') }}" class="rounded-md bg-white px-5 py-3 text-sm font-semibold text-brand-900 hover:bg-brand-100 focus-visible:ring-2 focus-visible:ring-brand-400">Masuk ke SIPOLAR</a>
                        <a href="#alur" class="rounded-md border border-brand-300 px-5 py-3 text-sm font-medium text-white hover:bg-brand-800 focus-visible:ring-2 focus-visible:ring-brand-400">Informasi Sistem</a>
                    </div>
                </div>

                {{-- Ilustrasi dokumen sebagai aksen visual, bukan diagram atau fitur baru. --}}
                <div class="hidden justify-center lg:flex" aria-hidden="true">
                    <svg class="h-auto w-full max-w-[248px] text-brand-200" viewBox="0 0 248 224" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false">
                        <rect x="35" y="16" width="164" height="192" rx="8" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".18"/>
                        <path d="M73 35h91l40 40v123a8 8 0 0 1-8 8H73a8 8 0 0 1-8-8V43a8 8 0 0 1 8-8Z" class="fill-brand-800" stroke="currentColor" stroke-opacity=".55" stroke-width="1.5"/>
                        <path d="M164 35v32a8 8 0 0 0 8 8h32" stroke="currentColor" stroke-opacity=".55" stroke-width="1.5" stroke-linejoin="round"/>
                        <path d="M89 90h47" stroke="currentColor" stroke-opacity=".8" stroke-width="3" stroke-linecap="round"/>
                        <path d="M89 111h88M89 127h88M89 143h70M89 159h88M89 175h47" stroke="currentColor" stroke-opacity=".35" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </div>
            </div>
        </section>

        <section id="alur" class="mx-auto max-w-7xl px-5 py-10 sm:px-8">
            <h2 class="text-xl font-semibold text-brand-900">Proses Pengajuan</h2>
            <div class="mt-4 divide-y divide-line rounded-md border border-line bg-white">
                @foreach ([
                    ['Pengajuan proposal', 'Mahasiswa mengunggah berkas proposal awal.'],
                    ['Review dan revisi', 'Dosen pembimbing memeriksa proposal dan memberikan masukan.'],
                    ['Persetujuan', 'Dosen pembimbing memberikan persetujuan proposal.'],
                    ['Penjadwalan Sempro', 'Prodi menetapkan waktu dan ruang seminar proposal.']
                ] as [$label, $description])
                    <div class="grid gap-1 px-5 py-3.5 sm:grid-cols-[220px_1fr] sm:gap-4">
                        <h3 class="text-sm font-semibold text-ink">{{ $label }}</h3>
                        <p class="text-sm leading-6 text-muted">{{ $description }}</p>
                    </div>
                @endforeach
            </div>

            <h2 class="mt-8 text-xl font-semibold text-brand-900">Pengguna Sistem</h2>
            <div class="mt-4 grid gap-4 md:grid-cols-3">
                @foreach ([
                    ['Mahasiswa', 'Mengajukan proposal, melihat catatan revisi, dan memantau status pengajuan.'],
                    ['Dosen Pembimbing', 'Memeriksa proposal, memberikan komentar dan revisi, serta persetujuan.'],
                    ['Prodi', 'Mengelola administrasi pembimbing, monitoring pengajuan, dan penjadwalan Sempro.']
                ] as [$label, $description])
                    <section class="rounded-md border border-line border-t-2 border-t-brand-300 bg-white p-5">
                        <h3 class="text-base font-semibold text-brand-900">{{ $label }}</h3>
                        <p class="mt-2 text-sm leading-6 text-muted">{{ $description }}</p>
                    </section>
                @endforeach
            </div>
        </section>
    </main>

    <footer class="border-t border-line bg-white">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-2 px-5 py-5 text-xs text-muted sm:px-8">
            <span>© {{ date('Y') }} SIPOLAR</span>
            <span>Sistem Pengajuan Proposal Seminar Proposal</span>
        </div>
    </footer>
</body>
</html>
