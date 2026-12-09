@extends('layouts.app')

@section('title', 'Jadwalkan Sempro')
@section('page-title', 'Jadwalkan Seminar Proposal')
@section('page-subtitle', 'Pilih tanggal, waktu dan ruang pelaksanaan.')

@section('content')
<div class="max-w-[860px] rounded-md border border-slate-200/80 bg-white p-5  sm:p-7">
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 pb-5">
        <div>
            <h3 class="text-lg font-semibold tracking-tight text-slate-900">{{ $proposal->judul }}</h3>
            <p class="text-sm leading-6 text-slate-500">{{ $proposal->mahasiswa->nama }} · {{ $proposal->mahasiswa->nim }}</p>
        </div>
        @include('partials.status-badge', ['status' => $proposal->status])
    </div>

    @if ($errors->any())
        <div class="mb-5 rounded-md border px-4 py-3 text-sm font-medium border-rose-200 bg-rose-50 text-rose-800">
            <ul class="list-disc space-y-1 pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.jadwal.store', $proposal->id_prop) }}" method="POST">
        @csrf

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
            <div class="mb-5 space-y-2">
                <label for="tanggal" class="mb-1 block text-xs font-medium   text-slate-600">Tanggal</label>
                <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal') }}" required class="w-full rounded-md border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800  outline-none transition placeholder:text-slate-400 focus:border-brand-400 focus:ring-2 focus:ring-brand-100 disabled:bg-slate-100">
            </div>
            <div class="mb-5 space-y-2">
                <label for="waktu" class="mb-1 block text-xs font-medium   text-slate-600">Waktu</label>
                <input type="time" id="waktu" name="waktu" value="{{ old('waktu') }}" required class="w-full rounded-md border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800  outline-none transition placeholder:text-slate-400 focus:border-brand-400 focus:ring-2 focus:ring-brand-100 disabled:bg-slate-100">
            </div>
            <div class="mb-5 space-y-2">
                <label for="ruang" class="mb-1 block text-xs font-medium   text-slate-600">Ruang</label>
                <input type="text" id="ruang" name="ruang" value="{{ old('ruang') }}" maxlength="50" placeholder="Contoh: Ruang Sidang 1" required class="w-full rounded-md border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800  outline-none transition placeholder:text-slate-400 focus:border-brand-400 focus:ring-2 focus:ring-brand-100 disabled:bg-slate-100">
            </div>
        </div>

        <div class="mt-6 flex flex-wrap items-center gap-3">
            <button class="inline-flex min-h-10 items-center justify-center gap-2 rounded-md px-4 py-2.5 text-center text-sm font-semibold transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-200 disabled:cursor-not-allowed disabled:opacity-60 border border-brand-700 bg-brand-700 text-white   hover:bg-brand-800" type="submit">Simpan Jadwal</button>
            <a class="inline-flex min-h-10 items-center justify-center gap-2 rounded-md px-4 py-2.5 text-center text-sm font-semibold transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-200 disabled:cursor-not-allowed disabled:opacity-60 border border-slate-200 bg-white text-slate-700 hover:border-brand-300 hover:bg-brand-50 hover:text-brand-800" href="{{ route('admin.jadwal.index') }}">Batal</a>
        </div>
    </form>
</div>
@endsection
