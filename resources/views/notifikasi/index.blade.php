@extends('layouts.app')

@section('title', 'Pusat Notifikasi')
@section('page-title', 'Pusat Notifikasi')
@section('page-subtitle', 'Pantau informasi terbaru dan tindak lanjuti aktivitas SIPOLAR.')

@section('content')
@php
    // Hitung notifikasi akun yang sedang login, bukan seluruh pengguna.
    $jumlahBelumDibaca = auth()->user()->unreadNotifications()->count();
    $jumlahNotifikasi = $notifications->total();
@endphp

<div class="mx-auto max-w-6xl space-y-5">

    {{-- ANGKA RINGKAS --}}
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2" aria-label="Statistik notifikasi">
        <div class="flex items-center justify-between rounded-md border border-line bg-white px-5 py-4 ">
            <div>
                <p class="text-xs font-semibold text-slate-500">Total Notifikasi</p>
                <p class="mt-1 text-2xl font-semibold text-brand-900">{{ $jumlahNotifikasi }}</p>
            </div>
            <span class="flex size-11 items-center justify-center rounded-md bg-brand-50 text-brand-700">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="4" y="4" width="16" height="16" rx="3"/><path d="M8 9h8M8 13h8M8 17h5"/>
                </svg>
            </span>
        </div>
        <div class="flex items-center justify-between rounded-md border border-line bg-white px-5 py-4 ">
            <div>
                <p class="text-xs font-semibold text-slate-500">Belum Dibaca</p>
                <p class="mt-1 text-2xl font-semibold text-brand-900">{{ $jumlahBelumDibaca }}</p>
            </div>
            <span class="flex size-11 items-center justify-center rounded-md bg-amber-50 text-amber-600">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4"/>
                </svg>
            </span>
        </div>
    </section>

    {{-- KOTAK MASUK --}}
    <section class="overflow-hidden rounded-md border border-line bg-white ">
        <header class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4 sm:px-6">
            <div>
                <h3 class="text-base font-semibold text-brand-900">Kotak Masuk</h3>
                <p class="mt-1 text-xs leading-5 text-slate-500">Urutan notifikasi dari yang terbaru.</p>
            </div>
            <span class="rounded-md bg-brand-50 px-3 py-1.5 text-[11px] font-semibold text-brand-700">
                {{ $jumlahNotifikasi }} Notifikasi
            </span>
        </header>

        @forelse($notifications as $n)
            @php
                $sudahDibaca = $n->read_at !== null;
            @endphp

            <article class="border-b border-slate-100 px-5 py-4 last:border-b-0 sm:px-6 {{ $sudahDibaca ? 'bg-white' : 'bg-brand-50/50' }}">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start">
                    {{-- Ikon status --}}
                    <div class="flex size-11 shrink-0 items-center justify-center rounded-md {{ $sudahDibaca ? 'bg-slate-100 text-slate-500' : 'bg-brand-100 text-brand-700' }}">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4"/>
                        </svg>
                    </div>

                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h4 class="break-words text-sm font-semibold {{ $sudahDibaca ? 'text-slate-700' : 'text-brand-900' }}">
                                {{ $n->data['judul'] ?? 'Aktivitas SIPOLAR' }}
                            </h4>
                            @if(!$sudahDibaca)
                                <span class="inline-flex items-center gap-1.5 rounded-md bg-brand-100 px-2.5 py-1 text-[10px] font-semibold text-brand-700">

                                    Baru
                                </span>
                            @else
                                <span class="inline-flex items-center rounded-md bg-slate-100 px-2.5 py-1 text-[10px] font-semibold text-slate-500">
                                    Dibaca
                                </span>
                            @endif
                        </div>

                        <p class="mt-2 whitespace-pre-line break-words text-sm leading-6 text-slate-600">
                            {{ $n->data['pesan'] ?? 'Ada aktivitas terbaru pada akun SIPOLAR Anda.' }}
                        </p>

                        <div class="mt-3 flex flex-wrap items-center gap-x-3 gap-y-2 text-xs text-slate-400">
                            <span class="inline-flex items-center gap-1.5">
                                <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>
                                </svg>
                                {{ $n->created_at?->format('d/m/Y · H:i') ?? '-' }}
                            </span>
                            <span aria-hidden="true" class="size-1 rounded-md bg-slate-300"></span>
                            <span>SIPOLAR</span>
                        </div>
                    </div>

                    {{-- POST sesuai route notifikasi.baca: tandai dibaca lalu arahkan ke detail --}}
                    <form method="POST" action="{{ route('notifikasi.baca', $n->id) }}" class="shrink-0 sm:pt-0.5">
                        @csrf
                        <button type="submit"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-md px-4 py-2.5 text-xs font-semibold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-violet-200 sm:w-auto {{ $sudahDibaca ? 'border border-line bg-white text-slate-700 hover:border-violet-200 hover:bg-brand-50 hover:text-brand-700' : 'bg-brand-600 text-white  hover:bg-brand-700' }}">
                            {{ $sudahDibaca ? 'Buka Detail' : 'Tandai Dibaca & Buka' }}
                            <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14m-6-6 6 6-6 6"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </article>
        @empty
            {{-- EMPTY STATE --}}
            <div class="flex flex-col items-center px-6 py-10 text-center">
                <h4 class="mt-5 text-lg font-semibold text-brand-900">Belum ada notifikasi</h4>
                <p class="mt-2 max-w-md text-sm leading-7 text-slate-500">
                    Saat ada pengajuan, keputusan, atau informasi terkait akun Anda, pemberitahuannya akan muncul di halaman ini.
                </p>

            </div>
        @endforelse
    </section>

    {{-- PAGINASI BAWAAN LARAVEL --}}
    @if($notifications->hasPages())
        <div class="rounded-md border border-line bg-white px-4 py-4  sm:px-6">
            {{ $notifications->links() }}
        </div>
    @endif

    <p class="text-center text-xs leading-6 text-slate-400">
        Membuka notifikasi akan menandainya sebagai sudah dibaca dan mengarahkan Anda ke halaman terkait.
    </p>
</div>
@endsection
