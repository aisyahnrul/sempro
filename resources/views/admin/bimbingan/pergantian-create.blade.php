
@extends('layouts.app')

@section('title', 'Pengajuan Pergantian Pembimbing')
@section('page-title', 'Pengajuan Pergantian Pembimbing')
@section('page-subtitle', 'Ajukan pergantian dosen pembimbing untuk divalidasi Kaprodi.')

@section('content')

<div class="max-w-3xl space-y-5">

    @if($errors->any())
        <div class="rounded-md border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="rounded-md border border-slate-200 bg-white p-6 space-y-5">

        <div>
            <h3 class="text-base font-semibold text-slate-900">
                Informasi Mahasiswa
            </h3>
            <p class="mt-1 text-sm text-slate-500">
                Data mahasiswa yang akan diajukan pergantian pembimbingnya.
            </p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div class="rounded-md bg-slate-50 p-4">
                <p class="text-xs text-slate-500">Nama Mahasiswa</p>
                <p class="mt-2 text-sm font-semibold text-slate-900">
                    {{ $mahasiswa->nama }}
                </p>
            </div>

            <div class="rounded-md bg-slate-50 p-4">
                <p class="text-xs text-slate-500">NIM</p>
                <p class="mt-2 text-sm font-semibold text-slate-900">
                    {{ $mahasiswa->nim }}
                </p>
            </div>
        </div>

        <div class="rounded-md border border-slate-200 p-4">
            <p class="text-xs text-slate-500">Pembimbing Saat Ini</p>
            <p class="mt-2 text-sm font-semibold text-slate-900">
                {{ $bimbingan->dosen?->nama ?? '-' }}
            </p>
        </div>

        <form method="POST"
              action="{{ route('admin.bimbingan.pergantian.store', $mahasiswa->id_mhs) }}"
              class="space-y-4">

            @csrf

            <div>
                <label for="alasan" class="mb-2 block text-sm font-medium text-slate-700">
                    Alasan Pergantian Pembimbing
                    <span class="text-rose-500">*</span>
                </label>

                <textarea
                    id="alasan"
                    name="alasan"
                    rows="5"
                    maxlength="1000"
                    required
                    placeholder="Jelaskan alasan pengajuan pergantian dosen pembimbing..."
                    class="w-full rounded-md border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100"
                >{{ old('alasan') }}</textarea>
            </div>

            <div class="rounded-md border border-brand-200 bg-brand-50 p-4">
                <p class="text-sm leading-6 text-slate-700">
                    Permohonan ini akan dikirim kepada Kaprodi.
                    Keputusan dan penentuan dosen pengganti sepenuhnya
                    menjadi kewenangan Kaprodi.
                </p>
            </div>

            <div class="flex flex-wrap gap-3">
                <button type="submit"
                    class="rounded-md bg-brand-700 px-5 py-3 text-sm font-semibold text-white hover:bg-brand-800">
                    Kirim Permohonan
                </button>

                <a href="{{ route('admin.bimbingan.detail', $mahasiswa->id_mhs) }}"
                    class="rounded-md border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    Batal
                </a>
            </div>

        </form>
    </div>
</div>

@endsection
