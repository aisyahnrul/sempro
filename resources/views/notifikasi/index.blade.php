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

<div class="mx-auto max-w-6xl space-y-6">

    {{-- JUDUL DAN PENJELASAN --}}
    <section>
        <span class="inline-flex items-center gap-2 rounded-full border border-violet-200 bg-violet-50 px-3 py-1.5 text-[11px] font-extrabold uppercase tracking-[.13em] text-violet-700">
            <span class="size-1.5 rounded-full bg-violet-600"></span>
            Pusat Informasi SIPOLAR
        </span>
        <h2 class="mt-4 text-2xl font-extrabold tracking-tight text-[#302258] sm:text-3xl">
            Notifikasi Anda
        </h2>
        <p class="mt-2 max-w-2xl text-sm leading-7 text-slate-500">
            Lihat pemberitahuan tentang pengajuan, keputusan, dan aktivitas yang berkaitan dengan akun Anda.
        </p>
    </section>

    {{-- BANNER RINGKASAN --}}
    <section class="relative overflow-hidden rounded-[24px] bg-gradient-to-br from-[#302258] via-[#4C337B] to-[#7351AA] px-6 py-7 text-white shadow-[0_18px_40px_-24px_rgba(48,34,88,.65)] sm:px-8">
        <div class="pointer-events-none absolute -right-14 -top-20 size-56 rounded-full border border-white/15"></div>
        <div class="pointer-events-none absolute right-16 bottom-0 size-28 rounded-full bg-violet-200/10 blur-2xl"></div>
        <div class="relative flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-[11px] font-extrabold uppercase tracking-[.16em] text-violet-200">Ringkasan aktivitas</p>
                <h3 class="mt-3 text-xl font-extrabold tracking-tight sm:text-2xl">
                    {{ $jumlahBelumDibaca > 0 ? 'Ada informasi yang belum dibaca' : 'Semua notifikasi sudah dibaca' }}
                </h3>
                <p class="mt-2 max-w-lg text-sm leading-6 text-violet-100/90">
                    {{ $jumlahBelumDibaca > 0
                        ? 'Buka notifikasi untuk melihat detail aktivitas yang perlu Anda ketahui.'
                        : 'Notifikasi baru akan tampil di sini ketika ada aktivitas yang berkaitan dengan Anda.' }}
                </p>
            </div>
            <div class="flex shrink-0 items-center gap-3 rounded-2xl border border-white/20 bg-white/10 px-5 py-4 backdrop-blur-sm">
                <div class="flex size-11 items-center justify-center rounded-xl bg-white/15">
                    <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4"/>
                    </svg>
                </div>
                <div>
                    <p class="text-3xl font-extrabold leading-none">{{ $jumlahBelumDibaca }}</p>
                    <p class="mt-1 text-xs font-semibold text-violet-100">Belum dibaca</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ANGKA RINGKAS --}}
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2" aria-label="Statistik notifikasi">
        <div class="flex items-center justify-between rounded-2xl border border-slate-200/80 bg-white px-5 py-5 shadow-sm">
            <div>
                <p class="text-xs font-semibold text-slate-500">Total Notifikasi</p>
                <p class="mt-1 text-2xl font-extrabold text-[#302258]">{{ $jumlahNotifikasi }}</p>
            </div>
            <span class="flex size-11 items-center justify-center rounded-xl bg-violet-50 text-violet-700">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="4" y="4" width="16" height="16" rx="3"/><path d="M8 9h8M8 13h8M8 17h5"/>
                </svg>
            </span>
        </div>
        <div class="flex items-center justify-between rounded-2xl border border-slate-200/80 bg-white px-5 py-5 shadow-sm">
            <div>
                <p class="text-xs font-semibold text-slate-500">Belum Dibaca</p>
                <p class="mt-1 text-2xl font-extrabold text-[#302258]">{{ $jumlahBelumDibaca }}</p>
            </div>
            <span class="flex size-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4"/>
                </svg>
            </span>
        </div>
    </section>

    {{-- KOTAK MASUK --}}
    <section class="overflow-hidden rounded-[24px] border border-slate-200/90 bg-white shadow-sm">
        <header class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-5 sm:px-6">
            <div>
                <h3 class="text-base font-extrabold text-[#302258]">Kotak Masuk</h3>
                <p class="mt-1 text-xs leading-5 text-slate-500">Urutan notifikasi dari yang terbaru.</p>
            </div>
            <span class="rounded-full bg-violet-50 px-3 py-1.5 text-[11px] font-extrabold text-violet-700">
                {{ $jumlahNotifikasi }} Notifikasi
            </span>
        </header>

        @forelse($notifications as $n)
            @php
                $sudahDibaca = $n->read_at !== null;
            @endphp

            <article class="border-b border-slate-100 px-5 py-5 last:border-b-0 sm:px-6 {{ $sudahDibaca ? 'bg-white' : 'bg-violet-50/50' }}">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start">
                    {{-- Ikon status --}}
                    <div class="flex size-11 shrink-0 items-center justify-center rounded-xl {{ $sudahDibaca ? 'bg-slate-100 text-slate-500' : 'bg-violet-100 text-violet-700' }}">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4"/>
                        </svg>
                    </div>

                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h4 class="break-words text-sm font-extrabold {{ $sudahDibaca ? 'text-slate-700' : 'text-[#302258]' }}">
                                {{ $n->data['judul'] ?? 'Aktivitas SIPOLAR' }}
                            </h4>
                            @if(!$sudahDibaca)
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-violet-100 px-2.5 py-1 text-[10px] font-extrabold text-violet-700">
                                    <span class="size-1.5 rounded-full bg-violet-600"></span>
                                    Baru
                                </span>
                            @else
                                <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-bold text-slate-500">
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
                            <span aria-hidden="true" class="size-1 rounded-full bg-slate-300"></span>
                            <span>SIPOLAR</span>
                        </div>
                    </div>

                    {{-- POST sesuai route notifikasi.baca: tandai dibaca lalu arahkan ke detail --}}
                    <form method="POST" action="{{ route('notifikasi.baca', $n->id) }}" class="shrink-0 sm:pt-0.5">
                        @csrf
                        <button type="submit"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-xs font-extrabold transition focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-violet-200 sm:w-auto {{ $sudahDibaca ? 'border border-slate-200 bg-white text-slate-700 hover:border-violet-200 hover:bg-violet-50 hover:text-violet-700' : 'bg-violet-700 text-white shadow-[0_8px_18px_-12px_rgba(109,40,217,.9)] hover:bg-violet-800' }}">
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
            <div class="flex flex-col items-center px-6 py-16 text-center sm:py-20">
                <div class="relative flex size-20 items-center justify-center rounded-3xl bg-violet-50 text-violet-600">
                    <div class="absolute -right-1 -top-1 size-5 rounded-full border-4 border-white bg-violet-200"></div>
                    <svg class="size-9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4"/>
                    </svg>
                </div>
                <h4 class="mt-5 text-lg font-extrabold text-[#302258]">Belum ada notifikasi</h4>
                <p class="mt-2 max-w-md text-sm leading-7 text-slate-500">
                    Saat ada pengajuan, keputusan, atau informasi terkait akun Anda, pemberitahuannya akan muncul di halaman ini.
                </p>
                <span class="mt-5 inline-flex items-center gap-2 rounded-full bg-violet-50 px-4 py-2 text-xs font-bold text-violet-700">
                    <span class="size-1.5 rounded-full bg-violet-600"></span>
                    Tidak ada aktivitas baru
                </span>
            </div>
        @endforelse
    </section>

    {{-- PAGINASI BAWAAN LARAVEL --}}
    @if($notifications->hasPages())
        <div class="rounded-2xl border border-slate-200/80 bg-white px-4 py-4 shadow-sm sm:px-6">
            {{ $notifications->links() }}
        </div>
    @endif

    <p class="text-center text-xs leading-6 text-slate-400">
        Membuka notifikasi akan menandainya sebagai sudah dibaca dan mengarahkan Anda ke halaman terkait.
    </p>
</div>
@endsection
