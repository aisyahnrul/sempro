<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#302445">
    <title>Masuk · SIPOLAR</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-svh bg-canvas font-sans text-slate-900 antialiased lg:h-svh lg:overflow-hidden">
    <div class="grid min-h-svh lg:h-svh lg:min-h-0 lg:grid-cols-2">
        <!-- Kiri: identitas dan penjelasan; dibuat ringkas agar tidak terpotong di layar laptop. -->
        <section id="sipolar-login-kiri" class="relative hidden min-h-0 overflow-hidden bg-brand-900 px-8 py-6 text-white lg:flex lg:h-dvh lg:flex-col xl:px-12 xl:py-8" aria-label="Tentang SIPOLAR">

            <a href="{{ url('/') }}" class="relative z-10 inline-flex w-fit shrink-0 items-center gap-3">

                <span class="text-xl font-semibold tracking-wide">SIPOLAR</span>
            </a>

            <div class="relative z-10 my-auto max-w-[550px] py-4">

                <h1 class="mt-4 text-3xl xl:text-4xl font-semibold leading-[1.12] ">
                    Sistem Pengajuan Proposal Seminar Proposal
                </h1>
                <p class="mt-4 max-w-[500px] text-sm leading-6 text-violet-100/80 xl:text-[15px]">
                    Sistem informasi untuk pengajuan, review, revisi, persetujuan, dan penjadwalan seminar proposal.
                </p>

            </div>

            <p class="relative z-10 shrink-0 text-[11px] text-violet-200/70">© {{ date('Y') }} SIPOLAR · Seminar Proposal</p>
        </section>

        <!-- Kanan: seluruh login muat di desktop normal; tetap dapat di-scroll bila viewport terlalu pendek atau muncul error validasi. -->
        <main class="flex min-h-svh flex-col overflow-y-auto px-6 py-6 sm:px-10 lg:h-svh lg:min-h-0 lg:px-10 lg:py-3 xl:px-16">
            <div class="mx-auto my-auto w-full max-w-[440px] py-3">
                <a href="{{ url('/') }}" class="mb-4 inline-flex items-center gap-2 text-xs font-semibold text-brand-700 transition hover:text-violet-950">← Kembali ke beranda</a>

                <div class="mb-5">

                    <h2 class="mt-3 text-2xl font-semibold leading-[1.15]  text-brand-900">
                        Masuk ke SIPOLAR
                    </h2>
                    <p class="mt-2 text-sm leading-6 text-slate-500">Masuk menggunakan akun yang diberikan oleh Prodi untuk mengakses sistem.</p>
                </div>

                @if($errors->any())
                    <div role="alert" class="mb-4 rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-800">
                        <strong class="mb-1 block">Login belum berhasil</strong>
                        <ul class="list-disc space-y-1 pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif

                <form action="{{ route('login.proses') }}" method="POST" class="space-y-3.5">
                    @csrf
                    <div>
                        <label for="username" class="mb-1.5 block text-sm font-medium text-slate-600">NIM / NIP / Username </label>
                        <input type="text" name="username" id="username" value="{{ old('username') }}" autocomplete="username" required autofocus placeholder="Masukkan identitas akun"
                            class="w-full rounded-md border border-line bg-white px-4 py-3 text-sm font-medium text-slate-900  outline-none transition placeholder:text-slate-400 focus:border-violet-400 focus:ring-2 focus:ring-violet-100">
                    </div>
                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-medium text-slate-600">Password</label>
                        <input type="password" name="password" id="password" autocomplete="current-password" required placeholder="Masukkan password"
                            class="w-full rounded-md border border-line bg-white px-4 py-3 text-sm font-medium text-slate-900  outline-none transition placeholder:text-slate-400 focus:border-violet-400 focus:ring-2 focus:ring-violet-100">
                    </div>
                    <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-md bg-brand-600 px-5 py-3.5 text-sm font-semibold text-white   transition hover:bg-brand-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet-500">
                        Masuk
                    </button>
                </form>

                <div class="mt-4 rounded-md border border-violet-100 bg-brand-50/75 px-4 py-3 text-xs leading-5 text-slate-600">
                    <strong class="block text-brand-800">Butuh bantuan akses?</strong>
                    Hubungi pihak Prodi melalui kanal komunikasi resmi yang berlaku.
                </div>
            </div>
        </main>
    </div>
</body>
</html>
