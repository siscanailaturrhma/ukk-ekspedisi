@props([
    'label' => null,
    'name',
    'type' => 'text',
    'value' => null,
    'help' => null,
    'error' => null,
])

<div>
    @if ($label)
        <label for="{{ $name }}" class="mb-1.5 block text-sm font-semibold text-dark-text">{{ $label }}</label>
    @endif
    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ $value }}"
        {{ $attributes->merge(['class' => 'ui-form-control', 'aria-invalid' => $error ? 'true' : 'false']) }}
    >
    @if ($error)
        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $error }}</p>
    @elseif ($help)
        <p class="mt-1.5 text-xs text-slate-500">{{ $help }}</p>
    @endif
</div>
