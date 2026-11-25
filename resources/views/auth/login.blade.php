<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#302258">
    <title>Masuk · SIPOLAR</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-svh bg-[#F8F7FD] font-sans text-slate-900 antialiased lg:h-svh lg:overflow-hidden">
    <div class="grid min-h-svh lg:h-svh lg:min-h-0 lg:grid-cols-2">
        <!-- Kiri: identitas dan penjelasan; dibuat ringkas agar tidak terpotong di layar laptop. -->
        <section id="sipolar-login-kiri" class="relative hidden min-h-0 overflow-hidden bg-[#302258] px-8 py-6 text-white lg:flex lg:h-dvh lg:flex-col xl:px-12 xl:py-8" aria-label="Tentang SIPOLAR">
            <div aria-hidden="true" class="pointer-events-none absolute -right-52 top-16 size-[520px] rounded-full border border-white/10"></div>
            <div aria-hidden="true" class="pointer-events-none absolute -right-32 top-28 size-[380px] rounded-full border border-white/10"></div>
            <div aria-hidden="true" class="pointer-events-none absolute -bottom-28 -left-24 size-[360px] rounded-full bg-violet-500/20 blur-[80px]"></div>

            <a href="{{ url('/') }}" class="relative z-10 inline-flex w-fit shrink-0 items-center gap-3">
                <span class="flex size-10 shrink-0 items-center justify-center rounded-xl border border-white/25 bg-white/10">
                    <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 5.5 12 2l8 3.5V12c0 5-3.4 8.1-8 10-4.6-1.9-8-5-8-10V5.5Z"/><path d="m8 12 2.5 2.5L16 9"/></svg>
                </span>
                <span class="text-xl font-extrabold tracking-wide">SIPOLAR</span>
            </a>

            <div class="relative z-10 my-auto max-w-[550px] py-4">
                <span class="inline-flex rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-[10px] font-bold tracking-[.14em] text-violet-100">ACADEMIC WORKSPACE</span>
                <h1 class="mt-4 text-[clamp(2.1rem,3vw,3.6rem)] font-extrabold leading-[1.12] tracking-[-.055em]">
                    Satu ruang untuk setiap langkah proposalmu.
                </h1>
                <p class="mt-4 max-w-[500px] text-sm leading-6 text-violet-100/80 xl:text-[15px]">
                    Ajukan proposal, diskusikan revisi dengan pembimbing, hingga pantau jadwal sempro dari satu tempat.
                </p>
                <div class="mt-6 flex w-fit min-w-[250px] items-center justify-between gap-7 rounded-2xl border border-white/15 bg-white/10 px-4 py-3 backdrop-blur">
                    <span class="text-xs font-bold sm:text-sm">Pengajuan → Review → ACC</span>
                </div>
            </div>

            <p class="relative z-10 shrink-0 text-[11px] text-violet-200/70">© {{ date('Y') }} SIPOLAR · Seminar Proposal</p>
        </section>

        <!-- Kanan: seluruh login muat di desktop normal; tetap dapat di-scroll bila viewport terlalu pendek atau muncul error validasi. -->
        <main class="flex min-h-svh flex-col overflow-y-auto px-6 py-6 sm:px-10 lg:h-svh lg:min-h-0 lg:px-10 lg:py-3 xl:px-16">
            <div class="mx-auto my-auto w-full max-w-[440px] py-3">
                <a href="{{ url('/') }}" class="mb-4 inline-flex items-center gap-2 text-xs font-bold text-violet-700 transition hover:text-violet-950">← Kembali ke beranda</a>

                <div class="mb-5">
                    <span class="inline-flex rounded-full bg-violet-100 px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-[.12em] text-violet-700">SIPOLAR / AKSES PENGGUNA</span>
                    <h2 class="mt-3 text-[clamp(2rem,2.7vw,2.7rem)] font-extrabold leading-[1.15] tracking-[-.05em] text-[#302258]">
                        Selamat datang kembali<span class="text-violet-600">.</span>
                    </h2>
                    <p class="mt-2 text-sm leading-6 text-slate-500">Masuk menggunakan akun yang diberikan oleh Prodi untuk melanjutkan aktivitasmu.</p>
                </div>

                @if($errors->any())
                    <div role="alert" class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-800">
                        <strong class="mb-1 block">Login belum berhasil</strong>
                        <ul class="list-disc space-y-1 pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif

                <form action="{{ route('login.proses') }}" method="POST" class="space-y-3.5">
                    @csrf
                    <div>
                        <label for="username" class="mb-1.5 block text-[11px] font-bold uppercase tracking-[.11em] text-slate-600">NIM / NIP / Username </label>
                        <input type="text" name="username" id="username" value="{{ old('username') }}" autocomplete="username" required autofocus placeholder="Masukkan identitas akun"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-medium text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-violet-400 focus:ring-4 focus:ring-violet-100">
                    </div>
                    <div>
                        <label for="password" class="mb-1.5 block text-[11px] font-bold uppercase tracking-[.11em] text-slate-600">Password</label>
                        <input type="password" name="password" id="password" autocomplete="current-password" required placeholder="Masukkan password"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-medium text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-violet-400 focus:ring-4 focus:ring-violet-100">
                    </div>
                    <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl bg-violet-700 px-5 py-3.5 text-sm font-extrabold text-white shadow-lg shadow-violet-200 transition hover:bg-violet-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet-500">
                        Masuk ke SIPOLAR <span aria-hidden="true">→</span>
                    </button>
                </form>

                <div class="mt-4 rounded-xl border border-violet-100 bg-violet-50/75 px-4 py-3 text-xs leading-5 text-slate-600">
                    <strong class="block text-violet-800">Butuh bantuan akses?</strong>
                    Hubungi pihak Prodi melalui kanal komunikasi resmi yang berlaku.
                </div>
            </div>
        </main>
    </div>
</body>
</html>
