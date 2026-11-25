@php
    $statusClass = match ($status) {
        'Diajukan', 'Ditinjau', 'Ditinjau Ulang' => 'bg-sky-50 text-sky-700 ring-sky-200',
        'Revisi' => 'bg-amber-50 text-amber-800 ring-amber-200',
        'Disetujui', 'Terjadwal' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'Ditolak' => 'bg-rose-50 text-rose-700 ring-rose-200',
        default => 'bg-violet-50 text-violet-700 ring-violet-200',
    };
@endphp
<span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-[11px] font-bold ring-1 ring-inset {{ $statusClass }}"><span class="size-1.5 rounded-full bg-current"></span>{{ $status }}</span>
