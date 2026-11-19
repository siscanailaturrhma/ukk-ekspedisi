@props(['type' => 'info', 'title' => null, 'message' => null])

@php
    $styles = [
        'success' => 'border-emerald-200 bg-emerald-50 text-emerald-800',
        'error' => 'border-red-200 bg-red-50 text-red-800',
        'warning' => 'border-amber-200 bg-amber-50 text-amber-800',
        'info' => 'border-sky/20 bg-light-blue text-navy',
    ];
@endphp

<div role="alert" {{ $attributes->merge(['class' => 'rounded-lg border px-4 py-3 text-sm ' . ($styles[$type] ?? $styles['info'])]) }}>
    @if ($title)<p class="mb-0.5 font-bold">{{ $title }}</p>@endif
    <p>{{ $message ?? $slot }}</p>
</div>
