
@extends('layouts.app')

@section('title', 'Dashboard Kaprodi')
@section('page-title', 'Dashboard Ketua Program Studi')

@section('content')
<div class="mx-auto max-w-6xl space-y-7">

{{-- RINGKASAN --}}
    <section>
        <div class="mb-4">
            <h3 class="text-lg font-semibold text-brand-900">
                Ringkasan Aktivitas
            </h3>
            <p class="mt-1 text-sm text-slate-500">
                Informasi permohonan yang membutuhkan perhatian Anda.
            </p>
        </div>

        <div class="grid gap-5 md:grid-cols-2">

            {{-- CARD PERMOHONAN --}}
            <div class="rounded-md border border-slate-200/80 bg-white p-6 transition">

                <div class="flex items-start justify-between gap-4">
                    @if($pending > 0)
                        <span class="rounded-md bg-amber-100 px-3 py-1.5 text-xs font-semibold text-amber-700">
                            Perlu Tindakan
                        </span>
                    @else
                        <span class="rounded-md bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                            Tidak Ada Antrean
                        </span>
                    @endif
                </div>

                <p class="mt-5 text-sm font-semibold text-slate-500">
                    Menunggu Keputusan
                </p>

                <p class="mt-2 text-4xl font-semibold text-brand-900">
                    {{ $pending }}
                </p>

                <p class="mt-2 text-xs leading-6 text-slate-500">
                    Permohonan pergantian dosen pembimbing yang belum diputuskan.
                </p>
            </div>

            {{-- CARD STATUS --}}
            <div class="rounded-md border border-slate-200/80 bg-white p-6 transition">
                <p class="mt-5 text-sm font-semibold text-slate-500">
                    Status Tindak Lanjut
                </p>

                <p class="mt-3 text-xl font-semibold text-brand-900">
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
            <h3 class="text-lg font-semibold text-brand-900">
                Akses Cepat
            </h3>
            <p class="mt-1 text-sm text-slate-500">
                Buka fitur yang sering digunakan Kaprodi.
            </p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">

            {{-- KEPUTUSAN --}}
            <a href="{{ route('kaprodi.pergantian.index') }}"
               class="group rounded-md border border-slate-200 bg-white p-5 transition hover:border-brand-200">



                <h4 class="mt-4 font-semibold text-slate-800 group-hover:text-brand-700">
                    Keputusan Pergantian
                </h4>
                <p class="mt-2 text-xs leading-6 text-slate-500">
                    Tinjau permohonan dan tentukan dosen pembimbing pengganti.
                </p>

                <div class="mt-5 text-xs font-semibold text-brand-700">
                    Buka halaman &rarr;
                </div>
            </a>

            {{-- NOTIFIKASI --}}
            <a href="{{ route('notifikasi.index') }}"
               class="group rounded-md border border-slate-200 bg-white p-5 transition hover:border-brand-200">



                <h4 class="mt-4 font-semibold text-slate-800 group-hover:text-brand-700">
                    Pusat Notifikasi
                </h4>
                <p class="mt-2 text-xs leading-6 text-slate-500">
                    Lihat pemberitahuan dan informasi terbaru dari SIPOLAR.
                </p>

                <div class="mt-5 text-xs font-semibold text-brand-700">
                    Buka halaman &rarr;
                </div>
            </a>

            {{-- DASHBOARD DOSEN --}}
            @if(auth()->user()->hasRole('dosen'))
                <a href="{{ route('dosen.dashboard') }}"
                   class="group rounded-md border border-slate-200 bg-white p-5 transition hover:border-brand-200">



                    <h4 class="mt-4 font-semibold text-slate-800 group-hover:text-brand-700">
                        Dashboard Dosen
                    </h4>

                    <p class="mt-2 text-xs leading-6 text-slate-500">
                    Akses kegiatan pembimbingan mahasiswa dan review proposal.
                    </p>

                    <div class="mt-5 text-xs font-semibold text-brand-700">
                        Buka halaman &rarr;
                    </div>
                </a>
            @endif

        </div>
    </section>

</div>
@endsection
