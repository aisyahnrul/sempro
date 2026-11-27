<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#302258">
    <title>@yield('title', 'SIPOLAR') · SIPOLAR</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F7F7FC] font-sans text-slate-800 antialiased selection:bg-violet-200 selection:text-violet-950">

@php
    $user = auth()->user();

    // Role menggunakan Spatie
    $isAdmin = $user->hasRole('admin');
    $isDosen = $user->hasRole('dosen');
    $isMahasiswa = $user->hasRole('mahasiswa');
    $isKaprodi = $user->aktifKaprodi();

    // Kaprodi diprioritaskan karena bisa sekaligus menjadi dosen
    $role = $isKaprodi ? 'kaprodi'
        : ($isAdmin ? 'admin'
        : ($isDosen ? 'dosen'
        : ($isMahasiswa ? 'mahasiswa' : 'lainnya')));

    // Identitas pengguna di sidebar
    $displayName = match ($role) {
        'mahasiswa' => $user->mahasiswa?->nama ?? $user->username,
        'dosen', 'kaprodi' => $user->dosen?->nama ?? $user->username,
        'admin' => 'Tim Program Studi',
        default => $user->username,
    };

    $roleLabel = match ($role) {
        'admin' => 'Admin Program Studi',
        'kaprodi' => 'Ketua Program Studi',
        'dosen' => 'Dosen Pembimbing',
        'mahasiswa' => 'Mahasiswa',
        default => 'Akses belum ditetapkan',
    };

    // Tujuan saat logo SIPOLAR diklik
    $homeRoute = match ($role) {
        'admin' => route('admin.dashboard'),
        'kaprodi' => route('kaprodi.dashboard'),
        'dosen' => route('dosen.dashboard'),
        'mahasiswa' => route('mahasiswa.dashboard'),
        default => route('password.edit'),
    };

    $initial = mb_strtoupper(mb_substr($displayName, 0, 1));

    // Navigasi sesuai role
    $navItems = match ($role) {
        'admin' => [
            ['Dashboard', 'admin.dashboard', 'admin.dashboard', 'home'],
            ['Monitoring Pengajuan', 'admin.monitoring.index', 'admin.monitoring.*', 'clipboard'],
            ['Dosen Pembimbing', 'admin.bimbingan.index', 'admin.bimbingan.*', 'users'],
            ['Pengajuan Ganti Dosen', 'admin.bimbingan.pengajuan_ganti', 'admin.bimbingan.pengajuan_ganti*', 'repeat'],
            ['Kelola Pengguna', 'admin.mahasiswa.index', 'admin.mahasiswa.*|admin.dosen.*', 'people'],
            ['Penjadwalan Sempro', 'admin.jadwal.index', 'admin.jadwal.*', 'calendar'],
        ],

        'kaprodi' => [
            ['Dashboard Kaprodi', 'kaprodi.dashboard', 'kaprodi.dashboard', 'home'],
            ['Keputusan Pergantian', 'kaprodi.pergantian.index', 'kaprodi.pergantian.*', 'repeat'],
        ],

        'dosen' => [
            ['Dashboard', 'dosen.dashboard', 'dosen.dashboard', 'home'],
            ['Mahasiswa Bimbingan', 'dosen.bimbingan.index', 'dosen.bimbingan.*|dosen.review.*', 'users'],
        ],

        'mahasiswa' => [
            ['Dashboard', 'mahasiswa.dashboard', 'mahasiswa.dashboard', 'home'],
            ['Status Pengajuan', 'mahasiswa.proposal.index', 'mahasiswa.proposal.index', 'clipboard'],
            ['Ajukan Proposal', 'mahasiswa.proposal.create', 'mahasiswa.proposal.create', 'plus'],
            ['Komentar & Revisi', 'mahasiswa.proposal.revisi', 'mahasiswa.proposal.revisi', 'message'],
            ['Jadwal Sempro', 'mahasiswa.jadwal.index', 'mahasiswa.jadwal.*', 'calendar'],
            ['Ganti Pembimbing', 'mahasiswa.bimbingan-ganti.create', 'mahasiswa.bimbingan-ganti.*', 'repeat'],
        ],

        default => [],
    };

    // Kaprodi tetap bisa menjalankan tugas sebagai dosen
    if ($isKaprodi && $isDosen) {
        $navItems[] = [
            'Dashboard Dosen',
            'dosen.dashboard',
            'dosen.dashboard',
            'home'
        ];

        $navItems[] = [
            'Mahasiswa Bimbingan',
            'dosen.bimbingan.index',
            'dosen.bimbingan.*|dosen.review.*',
            'users'
        ];
    }

    // Notifikasi tersedia untuk setiap pengguna login
    $navItems[] = [
        'Notifikasi',
        'notifikasi.index',
        'notifikasi.*',
        'message'
    ];
@endphp

<div class="relative min-h-screen lg:pl-[250px]">
    <div data-sidebar-overlay class="fixed inset-0 z-40 hidden bg-slate-950/50 backdrop-blur-[2px] lg:hidden"></div>
    <aside id="sipolar-sidebar" class="fixed inset-y-0 left-0 z-50 flex w-[250px] -translate-x-full flex-col overflow-hidden bg-[#292044] text-white shadow-2xl transition-transform duration-300 lg:translate-x-0" aria-label="Navigasi utama">
        <div class="pointer-events-none absolute -left-28 top-0 h-64 w-64 rounded-full bg-violet-600/25 blur-[75px]"></div>
        <div class="pointer-events-none absolute -right-24 bottom-36 h-52 w-52 rounded-full bg-fuchsia-500/10 blur-[70px]"></div>
        <div class="relative flex items-center justify-between px-5 pb-4 pt-5">
            <a href="{{ $homeRoute }}" class="flex items-center gap-3" aria-label="SIPOLAR, kembali ke dashboard">
                <span class="flex size-11 items-center justify-center rounded-2xl border border-white/20 bg-white/10 shadow-inner">
                    <svg class="size-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 5.5 12 2l8 3.5V12c0 5-3.4 8.1-8 10-4.6-1.9-8-5-8-10V5.5Z"/><path d="m8 12 2.5 2.5L16 9"/></svg>
                </span>
                <span class="leading-tight"><strong class="block text-xl font-extrabold tracking-[.025em]">SIPOLAR</strong><span class="text-[10px] font-semibold uppercase tracking-[.2em] text-violet-200/75">Seminar Proposal</span></span>
            </a>
            <button type="button" data-sidebar-close aria-label="Tutup navigasi" class="rounded-xl p-2 text-violet-100 hover:bg-white/10 lg:hidden"><svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="m6 6 12 12M18 6 6 18"/></svg></button>
        </div>
        <div class="relative mx-3 mb-3 rounded-2xl border border-white/10 bg-white/[.08] p-3">
            <div class="flex items-center gap-3">
                <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-[#A996ED] text-base font-extrabold text-[#292044]">{{ $initial }}</span>
                <div class="min-w-0"><div class="truncate text-sm font-bold">{{ $displayName }}</div><div class="mt-0.5 text-[11px] text-violet-200">{{ $roleLabel }}</div></div>
            </div>
        </div>
        <nav class="relative min-h-0 flex-1 space-y-0.5 overflow-y-auto no-scrollbar px-2.5 pb-2 lg:overflow-y-visible" aria-label="Menu SIPOLAR">
            <p class="mb-3 px-4 text-[10px] font-extrabold uppercase tracking-[.2em] text-violet-200/60">Menu Utama</p>
            @foreach($navItems as [$label, $routeName, $patterns, $icon])
                @php $active = collect(explode('|', $patterns))->contains(fn($pattern) => request()->routeIs($pattern)); @endphp
                <a href="{{ route($routeName) }}" @if($active) aria-current="page" @endif class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-[12px] font-semibold transition-all duration-200 {{ $active ? 'bg-white text-[#312353] shadow-[0_8px_24px_-12px_rgba(0,0,0,.4)]' : 'text-violet-100/80 hover:bg-white/10 hover:text-white' }}">
                    <svg class="size-[19px] shrink-0 {{ $active ? 'text-violet-700' : 'text-violet-200/75 group-hover:text-white' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        @switch($icon)
                            @case('home')<path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1V10Z"/>@break
                            @case('clipboard')<rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V2h6v2M9 10h6M9 14h6M9 18h4"/>@break
                            @case('users')<circle cx="9" cy="8" r="3"/><path d="M3 20v-2a6 6 0 0 1 12 0v2M17 5a3 3 0 0 1 0 6m0 4a5 5 0 0 1 4 5"/>@break
                            @case('people')<rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="9" cy="10" r="2"/><path d="M5 17a4 4 0 0 1 8 0m3-8h2m-2 4h2m-2 4h2"/>@break
                            @case('calendar')<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 3v4m10-4v4M3 10h18m-13 5h3"/>@break
                            @case('plus')<rect x="3" y="3" width="18" height="18" rx="3"/><path d="M12 7v10m-5-5h10"/>@break
                            @case('message')<path d="M21 11.5a8.5 8.5 0 0 1-8.5 8.5H5l1.8-4.3A8.5 8.5 0 1 1 21 11.5Z"/><path d="M9 11h7M9 14h4"/>@break
                            @case('repeat')<path d="M7 7h11l-3-3m3 3-3 3M17 17H6l3-3m-3 3 3 3"/>@break
                        @endswitch
                    </svg>
                    <span class="min-w-0">{{ $label }}</span>
                    @if($active)<span class="ml-auto size-1.5 rounded-full bg-violet-600"></span>@endif
                </a>
            @endforeach
            <p class="mb-3 mt-4 px-4 text-[10px] font-extrabold uppercase tracking-[.2em] text-violet-200/60">Akun</p>
            <a href="{{ route('password.edit') }}" class="group flex items-center gap-3 rounded-xl px-4 py-3 text-[13px] font-semibold transition-colors {{ request()->routeIs('password.*') ? 'bg-white text-[#312353]' : 'text-violet-100/80 hover:bg-white/10 hover:text-white' }}">
                <svg class="size-[19px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 1 1 8 0v3m-4 5v2"/></svg>Ubah Password
            </a>
        </nav>
        <div class="relative border-t border-white/10 px-3 py-3">
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-4 py-3 text-left text-[13px] font-semibold text-violet-100 transition-colors hover:bg-rose-400/10 hover:text-rose-100">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M10 17l5-5-5-5m5 5H3m8-9h7a3 3 0 0 1 3 3v12a3 3 0 0 1-3 3h-7"/></svg>Keluar dari sistem
                </button>
            </form>
        </div>
    </aside>

    <div class="min-h-screen">
        <header class="sticky top-0 z-30 border-b border-slate-200/70 bg-white/85 backdrop-blur-xl">
            <div class="mx-auto flex min-h-[62px] max-w-[1600px] items-center justify-between gap-4 px-5 sm:px-8 lg:px-10">
                <div class="flex min-w-0 items-center gap-3">
                    <button type="button" data-sidebar-open aria-label="Buka menu" aria-controls="sipolar-sidebar" aria-expanded="false" class="inline-flex size-10 items-center justify-center rounded-xl border border-slate-200 text-slate-700 lg:hidden"><svg class="size-5" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" fill="none" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button>
                    <div class="min-w-0"><div class="hidden text-[10px] font-bold uppercase tracking-[.15em] text-violet-500 sm:block">Workspace / {{ $roleLabel }}</div><div class="truncate text-base font-extrabold tracking-tight text-slate-900 sm:text-lg">{{ $roleLabel}}</div></div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="hidden rounded-full border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-500 md:inline-flex">{{ now()->format('d M Y') }}</span>
                    <div class="flex size-10 items-center justify-center rounded-xl bg-violet-100 text-sm font-extrabold text-violet-800" title="{{ $displayName }}">{{ $initial }}</div>
                </div>
            </div>
        </header>
        <main class="mx-auto max-w-[1600px] px-5 pb-10 pt-5 sm:px-8 lg:px-8 lg:pt-6">
            <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
                <div><h1 class="text-[clamp(1.55rem,2.5vw,2rem)] font-extrabold tracking-tight text-[#2E254B]">@yield('page-title', 'Dashboard')</h1><p class="mt-1.5 text-sm text-slate-500">@yield('page-subtitle', 'Kelola pengajuan seminar proposal dengan lebih terarah.')</p></div>
            </div>
            <div class="space-y-6">
                @if(session('success'))
                    <div data-flash role="status" class="flex items-start justify-between gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-semibold text-emerald-800"><span>✓ &nbsp; {{ session('success') }}</span><button type="button" data-dismiss-flash class="rounded-lg px-2 hover:bg-emerald-100" aria-label="Tutup notifikasi">×</button></div>
                @endif
                @if(session('error'))
                    <div data-flash role="alert" class="flex items-start justify-between gap-3 rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm font-semibold text-rose-800"><span>! &nbsp; {{ session('error') }}</span><button type="button" data-dismiss-flash class="rounded-lg px-2 hover:bg-rose-100" aria-label="Tutup notifikasi">×</button></div>
                @endif
                @yield('content')
            </div>
            <footer class="mt-10 flex flex-wrap justify-between gap-2 border-t border-slate-200 pt-6 text-[11px] font-medium text-slate-400"><span>© {{ date('Y') }} SIPOLAR</span><span>Sistem Pengajuan Proposal Seminar Proposal</span></footer>
        </main>
    </div>
</div>
@stack('scripts')
</body>
</html>
