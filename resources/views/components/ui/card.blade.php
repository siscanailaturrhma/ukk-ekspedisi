@props(['title' => null, 'subtitle' => null, 'padding' => true])

<div {{ $attributes->merge(['class' => 'rounded-xl border border-slate-200/80 bg-white shadow-sm']) }}>
    @if ($title || $subtitle)
        <div class="border-b border-slate-100 px-5 py-4">
            @if ($title)<h2 class="font-bold text-dark-text">{{ $title }}</h2>@endif
            @if ($subtitle)<p class="mt-1 text-sm text-slate-500">{{ $subtitle }}</p>@endif
        </div>
    @endif
    <div class="{{ $padding ? 'p-5' : '' }}">{{ $slot }}</div>
</div>
