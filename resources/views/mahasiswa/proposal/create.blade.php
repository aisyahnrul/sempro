@extends('layouts.app')
@section('title','Ajukan Proposal')
@section('page-title','Ajukan Proposal')
@section('page-subtitle', 'Mulai pengajuan dengan judul dan berkas proposal PDF.')
@section('content')
<div class="rounded-[24px] border border-slate-200/80 bg-white p-5 shadow-[0_12px_38px_-26px_rgba(32,29,69,.32)] sm:p-7">
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 pb-5"><div><h3 class="text-lg font-extrabold tracking-tight text-slate-900">Pengajuan Proposal</h3><p class="text-sm leading-6 text-slate-500">Isi judul dan unggah berkas proposal dalam format PDF.</p></div></div>
    @if ($errors->any())
        <div class="mb-5 rounded-2xl border px-4 py-3 text-sm font-medium border-rose-200 bg-rose-50 text-rose-800"><ul class="list-disc space-y-1 pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    <form action="{{ route('mahasiswa.proposal.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-5 space-y-2"><label for="judul" class="mb-1 block text-xs font-bold uppercase tracking-[.09em] text-slate-600">Judul Proposal</label><input type="text" id="judul" name="judul" value="{{ old('judul') }}" maxlength="255" required class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-violet-400 focus:ring-4 focus:ring-violet-100 disabled:bg-slate-100"></div>
        <div class="mb-5 space-y-2"><label for="file_proposal" class="mb-1 block text-xs font-bold uppercase tracking-[.09em] text-slate-600">Berkas Proposal (PDF)</label><input type="file" id="file_proposal" name="file_proposal" accept="application/pdf,.pdf" required class="w-full rounded-2xl border border-dashed border-violet-300 bg-violet-50/60 p-4 text-sm text-slate-600 file:mr-4 file:rounded-xl file:border-0 file:bg-violet-700 file:px-5 file:py-2.5 file:text-xs file:font-bold file:text-white hover:file:bg-violet-800 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-violet-100"><div class="text-xs leading-relaxed text-slate-500">Format PDF, maksimal 10 MB.</div></div>
        <div class="rounded-2xl border border-violet-100 bg-gradient-to-br from-violet-50 to-white p-4 text-sm leading-relaxed text-violet-900 sm:p-5"><p class="text-xs leading-relaxed text-slate-500">Setelah diajukan, proposal akan masuk ke proses review dosen pembimbing.</p></div>
        <div class="mt-6 flex flex-wrap items-center gap-3"><button class="inline-flex min-h-10 items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-center text-sm font-semibold transition-all duration-200 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-violet-200 disabled:cursor-not-allowed disabled:opacity-60 border border-violet-700 bg-violet-700 text-white shadow-[0_6px_18px_-9px_rgba(109,40,217,.8)] hover:-translate-y-0.5 hover:bg-violet-800 active:translate-y-0" type="submit">Kirim Proposal</button><a class="inline-flex min-h-10 items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-center text-sm font-semibold transition-all duration-200 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-violet-200 disabled:cursor-not-allowed disabled:opacity-60 border border-slate-200 bg-white text-slate-700 hover:border-violet-300 hover:bg-violet-50 hover:text-violet-800" href="{{ route('mahasiswa.proposal.index') }}">Batal</a></div>
    </form>
</div>
@endsection
