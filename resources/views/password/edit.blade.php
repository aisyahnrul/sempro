@extends('layouts.app')

@section('title', 'Ubah Password')
@section('page-title', 'Ubah Password')
@section('page-subtitle', 'Perbarui kata sandi akun Anda')

@section('content')

@if(auth()->user()->must_change_password)
    <div class="mb-5 max-w-[860px] rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4 text-sm font-semibold text-amber-900">
        Anda wajib mengganti password sementara sebelum dapat mengakses fitur SIPOLAR lainnya.
    </div>
@endif

<div class="max-w-[860px] rounded-[24px] border border-slate-200/80 bg-white p-5 shadow-[0_12px_38px_-26px_rgba(32,29,69,.32)] sm:p-7">

    <div class="mb-6 flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 pb-5">
        <div>
            <h3 class="text-lg font-extrabold tracking-tight text-slate-900">Ubah Password</h3>
            <p class="text-sm leading-6 text-slate-500">
                Gunakan password baru yang mudah diingat tetapi tidak mudah ditebak.
            </p>
        </div>
    </div>

    @if ($errors->any())
        <div class="mb-5 rounded-2xl border px-4 py-3 text-sm font-medium border-rose-200 bg-rose-50 text-rose-800">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('password.update') }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-5 space-y-2">
            <label for="current_password" class="mb-1 block text-xs font-bold uppercase tracking-[.09em] text-slate-600">
                Password Saat Ini
            </label>

            <input
                type="password"
                id="current_password"
                name="current_password"
                required
             class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-violet-400 focus:ring-4 focus:ring-violet-100 disabled:bg-slate-100">
        </div>

        <div class="mb-5 space-y-2">
            <label for="password" class="mb-1 block text-xs font-bold uppercase tracking-[.09em] text-slate-600">
                Password Baru
            </label>

            <input
                type="password"
                id="password"
                name="password"
                required
             class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-violet-400 focus:ring-4 focus:ring-violet-100 disabled:bg-slate-100">

            <div class="text-xs leading-relaxed text-slate-500">
                Minimal 8 karakter.
            </div>
        </div>

        <div class="mb-5 space-y-2">
            <label for="password_confirmation" class="mb-1 block text-xs font-bold uppercase tracking-[.09em] text-slate-600">
                Konfirmasi Password Baru
            </label>

            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                required
             class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-violet-400 focus:ring-4 focus:ring-violet-100 disabled:bg-slate-100">
        </div>

        <div class="mt-6 flex flex-wrap items-center gap-3">
            <button type="submit" class="inline-flex min-h-10 items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-center text-sm font-semibold transition-all duration-200 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-violet-200 disabled:cursor-not-allowed disabled:opacity-60 border border-violet-700 bg-violet-700 text-white shadow-[0_6px_18px_-9px_rgba(109,40,217,.8)] hover:-translate-y-0.5 hover:bg-violet-800 active:translate-y-0">
                Simpan Password
            </button>
        </div>

    </form>

</div>

@endsection