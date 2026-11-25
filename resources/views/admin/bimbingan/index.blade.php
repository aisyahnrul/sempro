@extends('layouts.app')
@section('title', 'Dosen Pembimbing')
@section('page-title', 'Dosen Pembimbing')
@section('page-subtitle', 'Kelola penugasan pembimbing dan monitor kapasitas bimbingan.')
@section('content')
<div class="rounded-[24px] border border-slate-200 bg-white p-6 shadow-sm sm:p-7">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3"><div><h3 class="text-lg font-extrabold text-slate-900">Beban bimbingan dosen</h3><p class="mt-1 text-sm text-slate-500">Jumlah mahasiswa dan kapasitas rekomendasi setiap dosen.</p></div><span class="rounded-full bg-violet-100 px-3 py-1.5 text-[11px] font-extrabold text-violet-700">{{ $dosen->count() }} dosen</span></div>
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @forelse($dosen as $dsn)
            @php $count=$dsn->bimbingan_count; $max=max(1,$dsn->max_bimbingan); $percent=min(100,round($count/$max*100)); @endphp
            <a href="{{ route('admin.bimbingan.dosen_detail',$dsn->id_dosen) }}" class="group rounded-[22px] border border-slate-200 bg-gradient-to-br from-white to-[#F9F7FF] p-5 transition-all duration-200 hover:-translate-y-1 hover:border-violet-300 hover:shadow-lg">
                <div class="flex items-start justify-between gap-3"><span class="flex size-11 shrink-0 items-center justify-center rounded-2xl bg-violet-100 text-sm font-extrabold text-violet-700">{{ mb_strtoupper(mb_substr($dsn->nama,0,1)) }}</span><span class="text-lg text-violet-500 transition group-hover:translate-x-1">↗</span></div>
                <h4 class="mt-4 line-clamp-2 text-sm font-extrabold text-slate-900">{{ $dsn->nama }}</h4><p class="mt-1 text-xs text-slate-500">NIP {{ $dsn->nip }}</p>
                <div class="mt-5 flex items-end gap-2"><strong class="text-3xl font-extrabold text-[#302258]">{{ $count }}</strong><span class="pb-1 text-xs text-slate-500">/ {{ $max }} mahasiswa</span></div>
                <div class="mt-3 h-2 w-full overflow-hidden rounded-full bg-violet-100"><div class="h-full rounded-full {{ $count>$max ? 'bg-rose-500' : ($count==$max ? 'bg-amber-500' : 'bg-violet-600') }}" style="width:{{ $percent }}%"></div></div>
                <p class="mt-3 text-[11px] font-bold {{ $count>$max ? 'text-rose-600' : ($count==$max ? 'text-amber-700' : 'text-emerald-700') }}">{{ $count>$max ? 'Melebihi rekomendasi' : ($count==$max ? 'Kapasitas tercapai' : 'Sesuai rekomendasi') }}</p>
            </a>
        @empty
            <div class="col-span-full rounded-2xl border border-dashed border-violet-200 bg-violet-50 px-5 py-10 text-center text-sm text-slate-600">Belum ada data dosen. Tambahkan melalui menu Kelola Pengguna.</div>
        @endforelse
    </div>
</div>
<div class="rounded-[24px] border border-slate-200 bg-white p-6 shadow-sm sm:p-7" data-enhanced-table data-page-size="8">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3"><div><h3 class="text-lg font-extrabold text-slate-900">Penentuan dosen pembimbing</h3><p class="mt-1 text-sm text-slate-500">Pilih mahasiswa untuk menentukan atau mengganti dosen pembimbing.</p></div><span class="rounded-full bg-violet-100 px-3 py-1.5 text-[11px] font-extrabold text-violet-700">{{ $mahasiswa->count() }} mahasiswa</span></div>
    @if($mahasiswa->isEmpty())
        <div class="rounded-2xl border border-dashed border-violet-200 bg-violet-50 p-12 text-center"><h4 class="font-extrabold text-slate-800">Belum ada mahasiswa</h4><p class="mt-2 text-sm text-slate-500">Tambahkan data mahasiswa terlebih dahulu.</p></div>
    @else
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3"><label for="searchMahasiswa" class="sr-only">Cari mahasiswa</label><div class="relative w-full max-w-md"><svg class="pointer-events-none absolute left-4 top-3.5 size-5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="6"/><path d="m16 16 4 4"/></svg><input data-table-search type="search" id="searchMahasiswa" placeholder="Cari nama atau NIM mahasiswa..." autocomplete="off" class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-11 pr-4 text-sm outline-none focus:border-violet-400 focus:ring-4 focus:ring-violet-100"></div><span data-visible-count class="text-xs font-medium text-slate-500"></span></div>
        <div class="overflow-x-auto rounded-2xl border border-slate-100"><table class="min-w-full text-left text-sm"><thead class="bg-slate-50"><tr><th data-sort class="px-5 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Mahasiswa <span class="text-violet-400">↕</span></th><th class="px-5 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">Aksi</th></tr></thead><tbody>@foreach($mahasiswa as $mhs)<tr><td class="border-t border-slate-100 px-5 py-4"><div class="flex items-center gap-3"><span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-violet-100 font-extrabold text-violet-700">{{ mb_strtoupper(mb_substr($mhs->nama,0,1)) }}</span><div><p class="font-bold text-slate-900">{{ $mhs->nama }}</p><p class="mt-1 text-xs text-slate-500">{{ $mhs->nim }} @if($mhs->bimbingan->isNotEmpty()) · <span class="font-semibold text-emerald-600">Sudah dibimbing</span>@else · <span class="font-semibold text-amber-700">Belum ditetapkan</span>@endif</p></div></div></td><td class="border-t border-slate-100 px-5 py-4 text-right"><a href="{{ route('admin.bimbingan.detail',$mhs->id_mhs) }}" class="inline-flex items-center gap-1 rounded-xl border border-violet-200 bg-white px-4 py-2 text-xs font-extrabold text-violet-700 transition hover:bg-violet-50">Detail <span>↗</span></a></td></tr>@endforeach</tbody></table></div><div class="mt-4 flex flex-wrap items-center justify-end gap-3" data-table-pagination></div>
    @endif
</div>
@endsection
