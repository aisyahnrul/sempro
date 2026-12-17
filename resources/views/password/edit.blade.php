@extends('layouts.app')

@section('title', 'Pengaturan Akun')
@section('page-title', 'Pengaturan Akun')
@section('page-subtitle', 'Kelola email dan kata sandi akun Anda')
@section('content')

@if(auth()->user()->must_change_password)
    <div class="mb-5 max-w-[680px] rounded-md border border-amber-200 bg-amber-50 px-5 py-4 text-sm font-semibold text-amber-900">
        Anda wajib mengganti password sementara sebelum dapat mengakses fitur SIPOLAR lainnya.
    </div>
@endif

<div class="max-w-[680px] rounded-md border border-line bg-white p-5  sm:p-7">

    <div class="mb-6 flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 pb-5">
        <div>

            <p class="text-sm leading-6 text-slate-500">
                Gunakan password baru yang mudah diingat tetapi tidak mudah ditebak.
            </p>
        </div>
    </div>

    @if ($errors->any())
        <div class="mb-5 rounded-md border px-4 py-3 text-sm font-medium border-rose-200 bg-rose-50 text-rose-800">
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

        @if(auth()->user()->must_change_password && blank(auth()->user()->email))
            <div class="mb-5 space-y-2">
                <label for="email"
                    class="mb-1 block text-sm font-medium text-slate-600">
                    Alamat Email
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="nama@email.com"
                    required
                    class="w-full rounded-md border border-line bg-white px-4 py-3 text-sm text-slate-800 outline-none focus:border-violet-400 focus:ring-2 focus:ring-violet-100">

                <p class="text-xs leading-relaxed text-slate-500">
                    Email digunakan untuk menerima notifikasi SIPOLAR.
                </p>
            </div>
        @endif

        <div class="mb-5 space-y-2">
            <label for="current_password" class="mb-1 block text-sm font-medium text-slate-600">
                Password Saat Ini
            </label>

            <input
                type="password"
                id="current_password"
                name="current_password"
                required
             class="w-full rounded-md border border-line bg-white px-4 py-3 text-sm text-slate-800  outline-none transition placeholder:text-slate-400 focus:border-violet-400 focus:ring-2 focus:ring-violet-100 disabled:bg-slate-100">
        </div>

        <div class="mb-5 space-y-2">
            <label for="password" class="mb-1 block text-sm font-medium text-slate-600">
                Password Baru
            </label>

            <input
                type="password"
                id="password"
                name="password"
                required
             class="w-full rounded-md border border-line bg-white px-4 py-3 text-sm text-slate-800  outline-none transition placeholder:text-slate-400 focus:border-violet-400 focus:ring-2 focus:ring-violet-100 disabled:bg-slate-100">

            <div class="text-xs leading-relaxed text-slate-500">
                Minimal 8 karakter.
            </div>
        </div>

        <div class="mb-5 space-y-2">
            <label for="password_confirmation" class="mb-1 block text-sm font-medium text-slate-600">
                Konfirmasi Password Baru
            </label>

            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                required
             class="w-full rounded-md border border-line bg-white px-4 py-3 text-sm text-slate-800  outline-none transition placeholder:text-slate-400 focus:border-violet-400 focus:ring-2 focus:ring-violet-100 disabled:bg-slate-100">
        </div>

        <div class="mt-6 flex flex-wrap items-center gap-3">
            <button type="submit" class="inline-flex min-h-10 items-center justify-center gap-2 rounded-md px-4 py-2.5 text-center text-sm font-semibold transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-violet-200 disabled:cursor-not-allowed disabled:opacity-60 border border-violet-700 bg-brand-600 text-white   hover:bg-brand-700 ">
                Simpan Password
            </button>
        </div>

    </form>

</div>

    @if(!auth()->user()->must_change_password)

    <div class="mt-5 max-w-[680px] rounded-md border border-line bg-white p-5 sm:p-7">

        <h2 class="mb-2 text-base font-semibold text-slate-800">
            Pengaturan Email
        </h2>

        <p class="mb-5 text-sm text-slate-500">
            Lengkapi alamat email untuk menerima notifikasi SIPOLAR.
        </p>

        @if(auth()->user()->hasVerifiedEmail())
            <div class="mb-4 rounded-md bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                Email sudah terverifikasi.
            </div>
        @elseif(filled(auth()->user()->email))
            <div class="mb-4 rounded-md bg-amber-50 px-4 py-3 text-sm text-amber-800">
                Email belum terverifikasi.
            </div>
        @endif

        <form action="{{ route('email.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-5 space-y-2">
                <label for="account_email"
                    class="block text-sm font-medium text-slate-600">
                    Alamat Email
                </label>

                <input
                    type="email"
                    id="account_email"
                    name="email"
                    value="{{ old('email', auth()->user()->email) }}"
                    required
                    class="w-full rounded-md border border-line bg-white px-4 py-3 text-sm text-slate-800 outline-none focus:border-violet-400">
            </div>

            <div class="mb-5 space-y-2">
                <label for="email_current_password"
                    class="block text-sm font-medium text-slate-600">
                    Password Saat Ini
                </label>

                <input
                    type="password"
                    id="email_current_password"
                    name="current_password"
                    required
                    autocomplete="current-password"
                    class="w-full rounded-md border border-line bg-white px-4 py-3 text-sm text-slate-800 outline-none focus:border-violet-400">
            </div>

            <button type="submit"
                    class="rounded-md bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-700">
                Simpan Email
            </button>
        </form>

        @if(filled(auth()->user()->email) && !auth()->user()->hasVerifiedEmail())

            <form action="{{ route('verification.send') }}"
                method="POST"
                class="mt-4">
                @csrf

                <button type="submit"
                        class="text-sm font-semibold text-violet-700">
                    Kirim Ulang Email Verifikasi
                </button>
            </form>

        @endif

    </div>

    @endif

@endsection