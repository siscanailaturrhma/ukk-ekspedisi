@props([
    'type' => 'button',
    'variant' => 'primary',
    'href' => null,
    'size' => 'md',
])

@php
    $sizes = [
        'sm' => 'px-3 py-2 text-xs',
        'md' => 'px-4 py-2.5 text-sm',
        'lg' => 'px-5 py-3 text-base',
    ];
    $variants = [
        'primary' => 'bg-sky text-white shadow-sm hover:bg-navy',
        'secondary' => 'border border-slate-300 bg-white text-dark-text hover:bg-slate-50',
        'ghost' => 'text-sky hover:bg-light-blue',
        'danger' => 'bg-red-600 text-white hover:bg-red-700',
    ];
    $classes = 'inline-flex items-center justify-center gap-2 rounded-lg font-semibold transition duration-150 disabled:cursor-not-allowed disabled:opacity-50 ' . ($sizes[$size] ?? $sizes['md']) . ' ' . ($variants[$variant] ?? $variants['primary']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@endif
