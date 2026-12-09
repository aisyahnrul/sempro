@extends('layouts.app')
@section('title','Review Proposal')
@section('page-title','Review Proposal')
@section('page-subtitle', 'Periksa versi proposal, beri komentar, dan tentukan keputusan.')
@section('content')
<div class="rounded-md border border-slate-200/80 bg-white p-5 sm:p-7">
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 pb-5">
        <div>
            <h3 class="text-lg font-semibold text-slate-900">{{ $proposal->judul }}</h3>
            <p class="text-sm leading-6 text-slate-500">{{ $proposal->mahasiswa->nama }} · {{ $proposal->mahasiswa->nim }}</p>
        </div>
        @include('partials.status-badge', ['status' => $proposal->status])
    </div>
</div>

<div class="rounded-md border border-slate-200/80 bg-white p-5 sm:p-7">
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 pb-5"><h3 class="text-lg font-semibold text-slate-900">Riwayat Proposal</h3><span class="text-slate-500">{{ $versiProposal->count() }} versi</span></div>

    @forelse ($versiProposal->sortByDesc('versi') as $versi)
        <div class="mb-4 rounded-md border border-slate-200 bg-white p-5 transition-colors hover:border-brand-200">
            <div class="mb-4 flex flex-wrap items-start justify-between gap-4">
                <div>
                    <div class="text-base font-semibold text-slate-900">Versi {{ $versi->versi }}</div>
                    <div class="text-slate-500">Proposal "{{ $proposal->judul }}"</div>
                </div>
                @if ($loop->first)
                    <span class="inline-flex w-fit shrink-0 items-center gap-1.5 rounded-md px-3 py-1.5 text-xs font-semibold bg-brand-100 text-brand-700">Versi terbaru</span>
                @endif
            </div>

            <div class="flex flex-wrap items-center justify-between gap-4 rounded-md border border-slate-200 bg-slate-50 p-4">
                <div>
                    <div class="text-sm font-semibold text-slate-800">Proposal versi {{ $versi->versi }}</div>
                    <div class="text-slate-500">Diunggah {{ $versi->uploaded_at->format('d M Y, H:i') }}</div>
                </div>
                <a class="inline-flex min-h-10 items-center justify-center gap-2 rounded-md px-4 py-2.5 text-center text-sm font-semibold transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-200 disabled:cursor-not-allowed disabled:opacity-60 border border-slate-200 bg-white text-slate-700 hover:border-brand-300 hover:bg-brand-50 hover:text-brand-800 min-h-9 px-3 py-1.5 text-xs" href="{{ route('dosen.review.file', $versi->id_ver) }}" target="_blank">Lihat Proposal PDF</a>
            </div>

            @if ($versi->reviews->count())
                <div>
                    <div class="text-xs leading-relaxed text-slate-500">Riwayat Review dan Revisi Pembimbing</div>
                    <p class="text-sm leading-6 text-slate-500 text-xs leading-relaxed text-slate-500">Riwayat review dari pembimbing sebelumnya tetap ditampilkan sebagai referensi pembimbing saat ini.</p>
                    @foreach ($versi->reviews as $review)
                        <div class="mt-3 rounded-md border-l-4 border-brand-400 bg-brand-50/70 p-4">
                            <div>
                                <div class="mb-1 text-xs font-semibold text-brand-800">
                                    {{ $review->dosen->nama ?? 'Dosen Pembimbing' }}
                                </div>

                                @if ($review->id_dosen == $dosen->id_dosen)
                                    <span class="inline-flex w-fit shrink-0 items-center gap-1.5 rounded-md px-3 py-1.5 text-xs font-semibold bg-emerald-100 text-emerald-700">Pembimbing Saat Ini</span>
                                @else
                                    <span class="inline-flex w-fit shrink-0 items-center gap-1.5 rounded-md px-3 py-1.5 text-xs font-semibold bg-brand-100 text-brand-700">Pembimbing Sebelumnya</span>
                                @endif
                            </div>

                            <div class="text-sm leading-relaxed text-slate-700">{{ $review->komentar }}</div>

                            <div class="text-slate-500">
                                {{ $review->created_at?->format('d M Y, H:i') }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm leading-6 text-slate-500">Belum ada review untuk versi ini.</p>
            @endif
        </div>
    @empty
        <div class="rounded-md border border-dashed border-brand-200 bg-brand-50/50 px-6 py-12 text-center"><h4 class="text-base font-semibold text-slate-900">Belum ada versi proposal</h4><p class="text-sm leading-6 text-slate-500">Belum ada file yang dapat direview.</p></div>
    @endforelse
</div>

@if (in_array($proposal->status, ['Diajukan', 'Ditinjau Ulang']))
    <div class="rounded-md border border-slate-200/80 bg-white p-5 sm:p-7">
        <div class="mb-6 flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 pb-5">
            <div>
                <h3 class="text-lg font-semibold text-slate-900">Berikan Review untuk Versi Terbaru</h3>
                <p class="text-sm leading-6 text-slate-500">Komentar dan keputusan di bawah ini akan disimpan pada versi proposal terbaru.</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="mb-5 rounded-md border px-4 py-3 text-sm font-medium border-rose-200 bg-rose-50 text-rose-800"><ul class="list-disc space-y-1 pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif

        <form action="{{ route('dosen.review.store', $proposal->id_prop) }}" method="POST">
            @csrf
            <div class="mb-5 space-y-2">
                <label for="komentar" class="mb-1 block text-xs font-semibold text-slate-600">Komentar / Revisi</label>
                <textarea id="komentar" name="komentar" maxlength="255" placeholder="Tuliskan komentar untuk proposal versi terbaru..." class="w-full rounded-md border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-brand-400 focus:ring-2 focus:ring-brand-100 disabled:bg-slate-100 min-h-30 resize-y">{{ old('komentar') }}</textarea>
                <div class="text-xs leading-relaxed text-slate-500">Wajib diisi ketika memilih “Minta Revisi”.</div>
            </div>
            <div class="mt-6 flex flex-wrap items-center gap-3">
                <button class="inline-flex min-h-10 items-center justify-center gap-2 rounded-md px-4 py-2.5 text-center text-sm font-semibold transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-200 disabled:cursor-not-allowed disabled:opacity-60 border border-slate-200 bg-white text-slate-700 hover:border-brand-300 hover:bg-brand-50 hover:text-brand-800" type="submit" name="action" value="revisi">Minta Revisi</button>
                <button class="inline-flex min-h-10 items-center justify-center gap-2 rounded-md px-4 py-2.5 text-center text-sm font-semibold transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-200 disabled:cursor-not-allowed disabled:opacity-60 border border-emerald-600 bg-emerald-600 text-white hover:bg-emerald-700" type="submit" name="action" value="setuju">Setujui Proposal</button>
            </div>
        </form>
    </div>
@else
    <div class="rounded-md border border-brand-100 bg-gradient-to-br from-brand-50 to-white p-4 text-sm leading-relaxed text-brand-900 sm:p-5">
        <p class="text-sm leading-6 text-slate-500"><b>Review sudah tidak tersedia untuk status ini.</b></p>
        <p class="text-xs leading-relaxed text-slate-500">Riwayat proposal tetap dapat dilihat, tetapi keputusan review baru hanya dilakukan pada status Diajukan atau Ditinjau Ulang.</p>
    </div>
@endif

<div class="mt-6 flex flex-wrap items-center gap-3">
    <a class="inline-flex min-h-10 items-center justify-center gap-2 rounded-md px-4 py-2.5 text-center text-sm font-semibold transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-200 disabled:cursor-not-allowed disabled:opacity-60 text-brand-700 hover:bg-brand-50" href="{{ route('dosen.bimbingan.index') }}">← Kembali ke Mahasiswa Bimbingan</a>
</div>
@endsection
