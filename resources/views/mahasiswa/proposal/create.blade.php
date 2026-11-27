
@extends('layouts.app')

@section('title', 'Ajukan Proposal')
@section('page-title', 'Ajukan Proposal')
@section('page-subtitle', 'Sistem Pengajuan Proposal SEMPRO')

@section('content')
<div class="mx-auto max-w-4xl space-y-6">

    {{-- INFORMASI HALAMAN --}}
    <div class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

        <div class="mb-7 border-b border-slate-100 pb-6">
            <h2 class="text-xl font-extrabold text-[#302258]">
                Form Pengajuan Proposal
            </h2>

            <p class="mt-2 text-sm leading-6 text-slate-500">
                Lengkapi periode akademik, judul proposal,
                dan unggah dokumen proposal dalam format PDF.
            </p>
        </div>

        {{-- ERROR VALIDASI --}}
        @if($errors->any())
            <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
                <p class="font-bold">Periksa kembali data pengajuan:</p>

                <ul class="mt-2 list-disc space-y-1 pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ route('mahasiswa.proposal.store') }}"
            method="POST"
            enctype="multipart/form-data"
            class="space-y-6"
        >
            @csrf

            {{-- TAHUN AJARAN --}}
            <div>
                <label for="tahun_ajaran_pengajuan"
                       class="block text-sm font-bold text-slate-700">
                    Tahun Ajaran Pengajuan
                </label>

                <p class="mt-1 text-xs text-slate-500">
                    Masukkan tahun ajaran saat proposal diajukan.
                </p>

                <input
                    type="text"
                    name="tahun_ajaran_pengajuan"
                    id="tahun_ajaran_pengajuan"
                    value="{{ old('tahun_ajaran_pengajuan') }}"
                    placeholder="Contoh: 2026/2027"
                    pattern="20[0-9]{2}/20[0-9]{2}"
                    maxlength="9"
                    required
                    class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-violet-500 focus:ring-4 focus:ring-violet-100"
                >

                @error('tahun_ajaran_pengajuan')
                    <p class="mt-2 text-xs font-semibold text-rose-600">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- SEMESTER AKADEMIK --}}
            <div>
                <label for="semester_akademik_pengajuan"
                       class="block text-sm font-bold text-slate-700">
                    Semester Akademik
                </label>

                <p class="mt-1 text-xs text-slate-500">
                    Pilih semester akademik saat proposal diajukan.
                </p>

                <select
                    name="semester_akademik_pengajuan"
                    id="semester_akademik_pengajuan"
                    required
                    class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-violet-500 focus:ring-4 focus:ring-violet-100"
                >
                    <option value="">Pilih Semester Akademik</option>

                    <option value="Ganjil"
                        @selected(old('semester_akademik_pengajuan') === 'Ganjil')>
                        Ganjil
                    </option>

                    <option value="Genap"
                        @selected(old('semester_akademik_pengajuan') === 'Genap')>
                        Genap
                    </option>
                </select>

                @error('semester_akademik_pengajuan')
                    <p class="mt-2 text-xs font-semibold text-rose-600">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- JUDUL PROPOSAL --}}
            <div>
                <label for="judul"
                       class="block text-sm font-bold text-slate-700">
                    Judul Proposal
                </label>

                <input
                    type="text"
                    name="judul"
                    id="judul"
                    value="{{ old('judul') }}"
                    maxlength="255"
                    placeholder="Masukkan judul proposal seminar"
                    required
                    class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-violet-500 focus:ring-4 focus:ring-violet-100"
                >

                @error('judul')
                    <p class="mt-2 text-xs font-semibold text-rose-600">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- DOKUMEN PDF --}}
            <div>
                <label for="file_proposal"
                       class="block text-sm font-bold text-slate-700">
                    Dokumen Proposal
                </label>

                <input
                    type="file"
                    name="file_proposal"
                    id="file_proposal"
                    accept=".pdf,application/pdf"
                    required
                    class="mt-2 block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 file:mr-4 file:rounded-lg file:border-0 file:bg-violet-100 file:px-4 file:py-2 file:font-semibold file:text-violet-700"
                >

                <p class="mt-2 text-xs text-slate-500">
                    Format PDF, maksimal 10 MB.
                </p>

                @error('file_proposal')
                    <p class="mt-2 text-xs font-semibold text-rose-600">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- INFORMASI --}}
            <div class="rounded-2xl border border-violet-100 bg-violet-50 p-4">
                <p class="text-xs leading-6 text-violet-800">
                    Setelah dikirim, proposal akan diteruskan
                    kepada dosen pembimbing untuk ditinjau.
                    Pastikan seluruh informasi sudah benar.
                </p>
            </div>

            {{-- AKSI --}}
            <div class="flex flex-wrap gap-3 border-t border-slate-100 pt-6">

                <a
                    href="{{ route('mahasiswa.proposal.index') }}"
                    class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-50"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-xl bg-violet-700 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-violet-200 transition hover:bg-violet-800"
                >
                    Kirim Proposal
                </button>

            </div>
        </form>
    </div>
</div>
@endsection
