<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#302445">
    <title>@yield('title', 'SIPOLAR') · SIPOLAR</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-canvas font-sans text-ink antialiased selection:bg-brand-200 selection:text-brand-950">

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

<div class="relative min-h-screen lg:pl-64">
    <div data-sidebar-overlay class="fixed inset-0 z-40 hidden bg-slate-950/50 lg:hidden"></div>
    <aside id="sipolar-sidebar" class="fixed inset-y-0 left-0 z-50 flex w-72 max-w-[88vw] -translate-x-full flex-col lg:w-64 lg:max-w-none overflow-hidden bg-brand-900 text-white transition-transform duration-200 motion-reduce:transition-none lg:translate-x-0" aria-label="Navigasi utama">
        <div class="relative flex items-center justify-between border-b border-white/10 shrink-0 px-4 py-4">
            <a href="{{ $homeRoute }}" class="flex items-center" aria-label="SIPOLAR, kembali ke dashboard">
                <span class="leading-tight"><strong class="block text-xl font-semibold tracking-wide">SIPOLAR</strong><span class="text-xs font-normal text-brand-200">Seminar Proposal</span></span>
            </a>
            <button type="button" data-sidebar-close aria-label="Tutup navigasi" class="rounded-md p-2 text-brand-100 hover:bg-white/10 lg:hidden"><svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="m6 6 12 12M18 6 6 18"/></svg></button>
        </div>
        <div class="relative mx-3 my-2 shrink-0 border-b border-white/10 px-1 pb-3">
            <div class="flex items-start gap-3">
                <span class="flex size-10 shrink-0 items-center justify-center rounded-md bg-brand-100 text-sm font-semibold text-brand-900">{{ $initial }}</span>
                <div class="min-w-0 flex-1">
                    <div class="whitespace-normal text-sm font-medium leading-5 [overflow-wrap:anywhere]">{{ $displayName }}</div>
                    <div class="mt-1 whitespace-normal text-xs leading-4 text-brand-200 [overflow-wrap:anywhere]">{{ $roleLabel }}</div>
                </div>
            </div>
        </div>
        <nav class="relative min-h-0 flex-1 space-y-0.5 overflow-x-hidden overflow-y-auto overscroll-contain no-scrollbar px-2 pb-3" aria-label="Menu SIPOLAR">
            <p class="mb-2 px-3 text-xs font-medium text-brand-200">Menu Utama</p>
            @foreach($navItems as [$label, $routeName, $patterns, $icon])
                @php
                    $active = collect(explode('|', $patterns))->contains(fn($pattern) => request()->routeIs($pattern));
                    if ($routeName === 'admin.bimbingan.index' && request()->routeIs('admin.bimbingan.pengajuan_ganti*')) {
                        $active = false;
                    }
                @endphp
                <a href="{{ route($routeName) }}" @if($active) aria-current="page" @endif class="group flex items-center gap-2 rounded-md px-2 py-2 text-[13px] font-medium transition-colors duration-150 {{ $active ? 'bg-brand-700 text-white' : 'text-brand-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="size-[19px] shrink-0 {{ $active ? 'text-white' : 'text-brand-200 group-hover:text-white' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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
                </a>
            @endforeach
            <p class="mb-2 mt-5 px-3 text-xs font-medium text-brand-200">Akun</p>
            <a href="{{ route('password.edit') }}" @if(request()->routeIs('password.*')) aria-current="page" @endif class="group flex items-center gap-2 rounded-md px-2 py-2 text-[13px] font-medium transition-colors {{ request()->routeIs('password.*') ? 'bg-brand-700 text-white' : 'text-brand-100 hover:bg-white/10 hover:text-white' }}">
                <svg class="size-[19px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 1 1 8 0v3m-4 5v2"/></svg>Pengaturan Akun
            </a>
        </nav>
        <div class="relative shrink-0 border-t border-white/10 px-2 py-2">
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button type="submit" class="flex w-full items-center gap-3 rounded-md px-2 py-2 text-left text-[13px] font-medium text-brand-100 transition-colors hover:bg-rose-400/10 hover:text-rose-100">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M10 17l5-5-5-5m5 5H3m8-9h7a3 3 0 0 1 3 3v12a3 3 0 0 1-3 3h-7"/></svg>Keluar
                </button>
            </form>
        </div>
    </aside>

    <div class="min-h-screen">
        <header class="sticky top-0 z-30 border-b border-line bg-surface">
            <div class="mx-auto flex min-h-[60px] max-w-[1600px] items-center justify-between gap-4 px-4 sm:px-6">
                <div class="flex min-w-0 items-center gap-3">
                    <button type="button" data-sidebar-open aria-label="Buka menu" aria-controls="sipolar-sidebar" aria-expanded="false" class="inline-flex size-10 items-center justify-center rounded-md border border-line text-ink lg:hidden"><svg class="size-5" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" fill="none" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button>
                    <div class="min-w-0 truncate text-sm font-medium text-ink">{{ $roleLabel }}</div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="hidden text-sm text-muted md:inline-flex">{{ now()->format('d M Y') }}</span>
                </div>
            </div>
        </header>
        <main class="mx-auto max-w-[1600px] px-4 pb-6 pt-5 sm:px-6">
            <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
                <div><h1 class="text-2xl font-semibold tracking-tight text-ink">@yield('page-title', 'Dashboard')</h1><p class="mt-1 text-sm text-muted">@yield('page-subtitle', 'Sistem pengajuan seminar proposal.')</p></div>
            </div>
            <div class="space-y-4">
                @if(session('success'))
                    <div data-flash role="status" class="flex items-start justify-between gap-3 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800"><span>✓ &nbsp; {{ session('success') }}</span><button type="button" data-dismiss-flash class="rounded-md px-2 hover:bg-emerald-100" aria-label="Tutup notifikasi">×</button></div>
                @endif
                @if(session('error'))
                    <div data-flash role="alert" class="flex items-start justify-between gap-3 rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800"><span>! &nbsp; {{ session('error') }}</span><button type="button" data-dismiss-flash class="rounded-md px-2 hover:bg-rose-100" aria-label="Tutup notifikasi">×</button></div>
                @endif
                @yield('content')
            </div>
            <footer class="mt-8 flex flex-wrap justify-between gap-2 border-t border-line pt-4 text-xs text-muted"><span>© {{ date('Y') }} SIPOLAR</span><span>Sistem Pengajuan Seminar Proposal</span></footer>
        </main>
    </div>
</div>
@stack('scripts')
</body>
</html>
