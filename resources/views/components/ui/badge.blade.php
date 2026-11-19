@props(['status' => null, 'label' => null, 'tone' => null])

@php
    $key = $tone ?? match (strtolower((string) $status)) {
        'berhasil', 'aktif', 'terkirim', 'selesai', 'sudah disetor' => 'success',
        'proses', 'transit', 'dikirim', 'pending' => 'info',
        'gagal kirim', 'nonaktif', 'retur' => 'danger',
        'menunggu', 'diterima', 'perlu verifikasi' => 'warning',
        default => 'neutral',
    };

    $tones = [
        'success' => 'bg-emerald-50 text-success ring-emerald-600/10',
        'info' => 'bg-light-blue text-sky ring-sky/10',
        'danger' => 'bg-red-50 text-red-700 ring-red-600/10',
        'warning' => 'bg-amber-50 text-amber-700 ring-amber-600/10',
        'neutral' => 'bg-slate-100 text-slate-700 ring-slate-600/10',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset ' . ($tones[$key] ?? $tones['neutral'])]) }}>
    {{ $label ?? $status ?? $slot }}
</span>
