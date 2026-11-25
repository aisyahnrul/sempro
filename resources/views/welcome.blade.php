<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#302258">
    <title>SIPOLAR — Proses Sempro, Lebih Terarah</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="overflow-x-hidden bg-[#F9F8FE] font-sans text-slate-900 antialiased">
    <div class="relative isolate overflow-x-clip">
        <div aria-hidden="true" class="pointer-events-none absolute -top-36 right-[-180px] size-[600px] rounded-full bg-violet-200/50 blur-[120px]"></div>
        <div aria-hidden="true" class="pointer-events-none absolute left-[-200px] top-[520px] size-[420px] rounded-full bg-fuchsia-100/60 blur-[110px]"></div>

        <!-- SCENE 1: header + hero + workflow, one desktop viewport -->
        <section id="beranda" class="relative flex min-h-svh flex-col">
            <header class="relative z-10 mx-auto flex h-[68px] w-full max-w-7xl shrink-0 items-center justify-between px-5 sm:px-7 lg:px-10">
                <a class="inline-flex items-center gap-3" href="{{ url('/') }}" aria-label="SIPOLAR - Beranda">
                    <span class="flex size-10 items-center justify-center rounded-2xl bg-[#302258] text-white shadow-lg shadow-violet-200">
                        <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 5.5 12 2l8 3.5V12c0 5-3.4 8.1-8 10-4.6-1.9-8-5-8-10V5.5Z"/><path d="m8 12 2.5 2.5L16 9"/>
                        </svg>
                    </span>
                    <span class="text-lg font-extrabold tracking-[.02em] text-[#302258] sm:text-xl">SIPOLAR</span>
                </a>
                <a class="inline-flex items-center gap-2 rounded-xl bg-violet-700 px-4 py-2.5 text-xs font-extrabold text-white shadow-lg shadow-violet-200 transition hover:-translate-y-0.5 hover:bg-violet-800 sm:px-5 sm:text-sm" href="{{ route('login') }}">
                    Masuk Sistem 
                </a>
            </header>

            <main class="relative z-10 flex flex-1 flex-col">
                <div id="landing-hero" class="mx-auto grid w-full flex-1 max-w-7xl items-center gap-6 px-5 py-6 sm:px-7 lg:min-h-0 lg:grid-cols-[1.04fr_.96fr] lg:gap-8 lg:px-10 lg:py-2">
                    <div class="relative z-10 max-w-2xl">
                        <span class="inline-flex items-center gap-2 rounded-full border border-violet-200 bg-white/75 px-3.5 py-2 text-[10px] font-extrabold uppercase tracking-[.12em] text-violet-700 sm:text-[11px]">
                            <span class="size-2 rounded-full bg-violet-500"></span> Workflow seminar proposal
                        </span>
                        <h1 class="mt-5 text-[clamp(2.35rem,4.3vw,4.4rem)] font-extrabold leading-[1.09] tracking-[-.06em] text-[#302258]">
                            Dari proposal <span class="relative text-violet-700">hingga jadwal<span aria-hidden="true" class="absolute bottom-[-5px] left-0 right-0 h-1.5 rounded-full bg-violet-200/80"></span></span>, dalam satu alur.
                        </h1>
                        <p class="mt-5 max-w-xl text-sm leading-7 text-slate-600 sm:text-[15px]">
                            SIPOLAR menyatukan proses pengajuan, review dosen, revisi, persetujuan, dan penjadwalan seminar proposal dalam ruang kerja yang terstruktur.
                        </p>
                        <div class="mt-6 flex flex-wrap items-center gap-3">
                            <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-2xl bg-[#302258] px-5 py-3 text-sm font-extrabold text-white shadow-xl shadow-violet-200 transition hover:-translate-y-1 hover:bg-violet-800">
                                Mulai menggunakan SIPOLAR <span aria-hidden="true">→</span>
                            </a>
                            <a href="#alur" class="inline-flex items-center rounded-2xl border border-violet-200 bg-white px-5 py-3 text-sm font-extrabold text-violet-800 transition hover:border-violet-400 hover:bg-violet-50">
                                Lihat alur sistem
                            </a>
                        </div>
                        <div class="mt-6 flex flex-wrap items-center gap-3 text-xs font-semibold text-slate-500">
                            <span class="flex -space-x-2" aria-hidden="true">
                                <span class="flex size-8 items-center justify-center rounded-full border-2 border-white bg-violet-100 font-extrabold text-violet-700">M</span>
                                <span class="flex size-8 items-center justify-center rounded-full border-2 border-white bg-indigo-100 font-extrabold text-indigo-700">D</span>
                                <span class="flex size-8 items-center justify-center rounded-full border-2 border-white bg-amber-100 font-extrabold text-amber-700">P</span>
                            </span>
                            Dirancang untuk mahasiswa, dosen, dan prodi
                        </div>
                    </div>

                    <div class="relative mx-auto w-full max-w-[545px]">
                        <div aria-hidden="true" class="absolute -inset-3 rotate-[4deg] rounded-[38px] bg-gradient-to-br from-violet-300/40 via-violet-200/20 to-fuchsia-200/30 blur-md"></div>
                        <div class="relative overflow-hidden rounded-[28px] border border-violet-200/70 bg-white/90 p-4 shadow-[0_35px_80px_-40px_rgba(51,31,107,.45)] backdrop-blur-xl sm:p-5">
                            <div class="flex items-center justify-between gap-3 border-b border-slate-100 pb-3">
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-[.2em] text-violet-500">Workflow overview</p>
                                    <h2 class="mt-1 text-lg font-extrabold tracking-tight text-slate-900">Perjalanan proposal</h2>
                                </div>
                                <span class="rounded-full bg-emerald-50 px-3 py-1.5 text-[10px] font-extrabold text-emerald-700">Terstruktur</span>
                            </div>
                            <div class="relative ml-4 mt-4 space-y-3 border-l-2 border-dashed border-violet-200 pb-1">
                                @foreach ([['01','Ajukan proposal','Mahasiswa mengunggah berkas awal','bg-violet-700 text-white'],['02','Review dan revisi','Dosen memeriksa serta memberi masukan','bg-indigo-100 text-indigo-700'],['03','Persetujuan','Proposal dinyatakan layak','bg-emerald-100 text-emerald-700'],['04','Penjadwalan sempro','Prodi menetapkan waktu dan ruang','bg-amber-100 text-amber-800']] as $step)
                                    <div class="relative flex items-start gap-3 pl-7">
                                        <span class="absolute -left-[17px] top-1 flex size-8 items-center justify-center rounded-xl border-[3px] border-white text-[10px] font-extrabold shadow-md {{ $step[3] }}">{{ $step[0] }}</span>
                                        <div class="min-w-0 flex-1 rounded-xl border border-slate-100 bg-slate-50/65 px-3 py-2.5">
                                            <h3 class="text-[13px] font-extrabold leading-5 text-slate-900">{{ $step[1] }}</h3>
                                            <p class="mt-0.5 text-[11px] leading-4 text-slate-500">{{ $step[2] }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="mt-4 flex items-center justify-between rounded-xl bg-[#302258] px-4 py-3 text-white">
                                <span class="text-xs font-semibold text-violet-100">Setiap tahapan dapat dipantau</span>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </section>

        <!-- SCENE 2: three roles + footer, one desktop viewport -->
        <section id="alur" class="relative flex min-h-svh flex-col justify-between border-t border-violet-100 bg-white/80">
            <div class="mx-auto flex w-full max-w-7xl flex-1 flex-col justify-center px-5 py-7 sm:px-7 lg:px-10 lg:py-6">
                <div class="max-w-2xl">
                    <p class="text-[11px] font-extrabold uppercase tracking-[.2em] text-violet-600">Satu platform, tiga peran</p>
                    <h2 class="mt-3 text-[clamp(1.8rem,3vw,2.4rem)] font-extrabold leading-tight tracking-tight text-[#302258]">Didesain untuk alur kerja masing-masing.</h2>
                    <p class="mt-3 text-sm leading-6 text-slate-500">Setiap pengguna mendapat akses dan aktivitas yang sesuai kebutuhannya, dari pengajuan hingga jadwal diterbitkan.</p>
                </div>
                <div class="mt-7 grid gap-4 md:grid-cols-3">
                    @foreach ([['01','Mahasiswa','Unggah proposal, lihat catatan revisi, dan pantau status secara mandiri.','from-violet-50 to-white','text-violet-700'],['02','Dosen Pembimbing','Tinjau berkas, berikan arahan perbaikan, dan lakukan persetujuan.','from-indigo-50 to-white','text-indigo-700'],['03','Prodi','Tetapkan pembimbing, monitor pengajuan, dan kelola jadwal sempro.','from-amber-50 to-white','text-amber-700']] as $card)
                        <div class="group flex min-h-[205px] flex-col rounded-[24px] border border-slate-200 bg-gradient-to-br {{ $card[3] }} p-6 transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                            <span class="text-xs font-extrabold tracking-[.15em] {{ $card[4] }}">{{ $card[0] }} / PERAN</span>
                            <h3 class="mt-8 text-lg font-extrabold tracking-tight text-slate-900">{{ $card[1] }}</h3>
                            <p class="mt-2 text-sm leading-6 text-slate-500">{{ $card[2] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
            <footer class="mx-auto flex min-h-[56px] w-full max-w-7xl flex-wrap items-center justify-between gap-2 border-t border-violet-100 px-5 py-3 text-xs font-medium text-slate-500 sm:px-7 lg:px-10">
                <span>© {{ date('Y') }} SIPOLAR</span>
                <span>Sistem Pengajuan Proposal Seminar Proposal</span>
            </footer>
        </section>
    </div>
</body>
</html>