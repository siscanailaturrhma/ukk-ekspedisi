@props(['caption' => null])

<div {{ $attributes->merge(['class' => 'overflow-x-auto rounded-xl border border-slate-200 bg-white']) }}>
    @if ($caption)<p class="border-b border-slate-100 px-4 py-3 text-sm font-semibold text-dark-text">{{ $caption }}</p>@endif
    <table class="ui-table">
        {{ $slot }}
    </table>
</div>
