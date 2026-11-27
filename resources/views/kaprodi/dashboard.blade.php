
@extends('layouts.app')

@section('title', 'Dashboard Kaprodi')
@section('page-title', 'Dashboard Ketua Program Studi')

@section('content')
<div class="mx-auto max-w-6xl space-y-7">

    {{-- WELCOME BANNER --}}
    <section class="relative overflow-hidden rounded-[28px] bg-gradient-to-br from-[#302258] via-[#503482] to-[#7954BC] p-7 text-white shadow-[0_18px_45px_-22px_rgba(72,43,130,.6)] sm:p-9">

        {{-- Dekorasi --}}
        <div class="pointer-events-none absolute -right-14 -top-20 size-64 rounded-full border border-white/10"></div>
        <div class="pointer-events-none absolute -right-5 top-10 size-44 rounded-full bg-white/5 blur-2xl"></div>
        <div class="pointer-events-none absolute bottom-0 right-24 size-24 rounded-full bg-violet-300/10 blur-xl"></div>

        <div class="relative z-10 max-w-2xl">

            <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-[11px] font-bold uppercase tracking-[.14em] text-violet-100">
                <span class="size-1.5 rounded-full bg-violet-200"></span>
                Ruang Kerja Kaprodi
            </span>

            <h2 class="mt-5 text-2xl font-extrabold tracking-tight sm:text-3xl">
                Selamat datang, Kaprodi!
            </h2>

            <p class="mt-3 max-w-xl text-sm leading-7 text-violet-100/90">
                Pantau permohonan pergantian pembimbing dan kelola
                keputusan akademik melalui SIPOLAR secara terpusat.
            </p>

            <a href="{{ route('kaprodi.pergantian.index') }}"
               class="mt-6 inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold text-violet-900 shadow-lg shadow-violet-950/10 transition hover:-translate-y-0.5 hover:bg-violet-50">
                Lihat Permohonan

                <svg class="size-4" fill="none" stroke="currentColor"
                     stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M5 12h14m-6-6 6 6-6 6"/>
                </svg>
            </a>
        </div>
    </section>

    {{-- RINGKASAN --}}
    <section>
        <div class="mb-4">
            <h3 class="text-lg font-extrabold text-[#302258]">
                Ringkasan Aktivitas
            </h3>
            <p class="mt-1 text-sm text-slate-500">
                Informasi permohonan yang membutuhkan perhatian Anda.
            </p>
        </div>

        <div class="grid gap-5 md:grid-cols-2">

            {{-- CARD PERMOHONAN --}}
            <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm transition hover:shadow-md">

                <div class="flex items-start justify-between gap-4">
                    <div class="flex size-12 items-center justify-center rounded-2xl bg-violet-100 text-violet-700">
                        <svg class="size-6" fill="none"
                             stroke="currentColor" stroke-width="1.8"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M8 7h11M8 12h11M8 17h7M4 7h.01M4 12h.01M4 17h.01"/>
                        </svg>
                    </div>

                    @if($pending > 0)
                        <span class="rounded-full bg-amber-100 px-3 py-1.5 text-[11px] font-bold text-amber-700">
                            Perlu Tindakan
                        </span>
                    @else
                        <span class="rounded-full bg-emerald-50 px-3 py-1.5 text-[11px] font-bold text-emerald-700">
                            Tidak Ada Antrean
                        </span>
                    @endif
                </div>

                <p class="mt-5 text-sm font-semibold text-slate-500">
                    Menunggu Keputusan
                </p>

                <p class="mt-2 text-4xl font-extrabold tracking-tight text-[#302258]">
                    {{ $pending }}
                </p>

                <p class="mt-2 text-xs leading-6 text-slate-500">
                    Permohonan pergantian dosen pembimbing yang belum diputuskan.
                </p>
            </div>

            {{-- CARD STATUS --}}
            <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm transition hover:shadow-md">

                <div class="flex size-12 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600">
                    <svg class="size-6" fill="none"
                         stroke="currentColor" stroke-width="1.8"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M9 12.75 11.25 15 15 9.75M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7l8-4Z"/>
                    </svg>
                </div>

                <p class="mt-5 text-sm font-semibold text-slate-500">
                    Status Tindak Lanjut
                </p>

                <p class="mt-3 text-xl font-extrabold text-[#302258]">
                    {{ $pending > 0 ? 'Perlu Ditinjau' : 'Tidak Ada Pengajuan Tertunda' }}
                </p>

                <p class="mt-2 text-xs leading-6 text-slate-500">
                    {{ $pending > 0
                        ? 'Terdapat permohonan mahasiswa yang membutuhkan keputusan Kaprodi.'
                        : 'Saat ini tidak ada permohonan pergantian pembimbing yang menunggu keputusan.' }}
                </p>
            </div>

        </div>
    </section>

    {{-- AKSES CEPAT --}}
    <section>
        <div class="mb-4">
            <h3 class="text-lg font-extrabold text-[#302258]">
                Akses Cepat
            </h3>
            <p class="mt-1 text-sm text-slate-500">
                Buka fitur yang sering digunakan Kaprodi.
            </p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">

            {{-- KEPUTUSAN --}}
            <a href="{{ route('kaprodi.pergantian.index') }}"
               class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:border-violet-200 hover:shadow-lg">

                <div class="flex size-11 items-center justify-center rounded-xl bg-violet-100 text-violet-700">
                    <svg class="size-5" fill="none"
                         stroke="currentColor" stroke-width="2"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M7 7h12m0 0-4-4m4 4-4 4M17 17H5m0 0 4-4m-4 4 4 4"/>
                    </svg>
                </div>

                <h4 class="mt-4 font-extrabold text-slate-800 group-hover:text-violet-700">
                    Keputusan Pergantian
                </h4>

                <p class="mt-2 text-xs leading-6 text-slate-500">
                    Tinjau permohonan dan tentukan dosen pembimbing pengganti.
                </p>

                <div class="mt-5 text-xs font-bold text-violet-700">
                    Buka halaman &rarr;
                </div>
            </a>

            {{-- NOTIFIKASI --}}
            <a href="{{ route('notifikasi.index') }}"
               class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:border-violet-200 hover:shadow-lg">

                <div class="flex size-11 items-center justify-center rounded-xl bg-sky-50 text-sky-700">
                    <svg class="size-5" fill="none"
                         stroke="currentColor" stroke-width="2"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4"/>
                    </svg>
                </div>

                <h4 class="mt-4 font-extrabold text-slate-800 group-hover:text-violet-700">
                    Pusat Notifikasi
                </h4>

                <p class="mt-2 text-xs leading-6 text-slate-500">
                    Lihat pemberitahuan dan informasi terbaru dari SIPOLAR.
                </p>

                <div class="mt-5 text-xs font-bold text-violet-700">
                    Buka halaman &rarr;
                </div>
            </a>

            {{-- DASHBOARD DOSEN --}}
            @if(auth()->user()->hasRole('dosen'))
                <a href="{{ route('dosen.dashboard') }}"
                   class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:border-violet-200 hover:shadow-lg">

                    <div class="flex size-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                        <svg class="size-5" fill="none"
                             stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2m18 0v-2a4 4 0 0 0-3-3.87M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm8-8.87a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </div>

                    <h4 class="mt-4 font-extrabold text-slate-800 group-hover:text-violet-700">
                        Dashboard Dosen
                    </h4>

                    <p class="mt-2 text-xs leading-6 text-slate-500">
                        Akses kegiatan pembimbingan mahasiswa dan review proposal.
                    </p>

                    <div class="mt-5 text-xs font-bold text-violet-700">
                        Buka halaman &rarr;
                    </div>
                </a>
            @endif

        </div>
    </section>

</div>
@endsection
