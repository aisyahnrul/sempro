@php
    $statusClass = match ($status) {
        'Diajukan', 'Ditinjau', 'Ditinjau Ulang' => 'bg-sky-50 text-sky-700 ring-sky-200',
        'Revisi' => 'bg-amber-50 text-amber-800 ring-amber-200',
        'Disetujui', 'Terjadwal' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'Ditolak' => 'bg-rose-50 text-rose-700 ring-rose-200',
        default => 'bg-slate-50 text-slate-700 ring-slate-200',
    };
@endphp
<span class="inline-flex items-center rounded px-2 py-1 text-xs font-medium ring-1 ring-inset {{ $statusClass }}">{{ $status }}</span>
