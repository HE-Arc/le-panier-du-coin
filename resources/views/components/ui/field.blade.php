@props(['for', 'label', 'hint' => null, 'size' => 'lg'])

@php
    $labelClasses = $size === 'sm'
        ? 'block text-sm font-semibold text-ink'
        : 'font-display text-lg font-semibold text-ink';
@endphp

<div {{ $attributes->merge(['class' => 'min-w-0']) }}>
    <label for="{{ $for }}" class="{{ $labelClasses }}">{{ $label }}</label>

    {{ $slot }}

    @if ($hint)
        <p class="mt-1.5 text-xs text-ink/55">{{ $hint }}</p>
    @endif
</div>
