@props(['label' => null, 'size' => 'md'])

@php
    $padding = match ($size) {
        'sm' => 'px-2.5 py-1',
        'xs' => 'px-2.5 py-0.5',
        default => 'px-3 py-1.5',
    };
@endphp

<span {{ $attributes->merge(['class' => "rounded-full {$padding} text-xs font-semibold"]) }}>{{ $label ?? $slot }}</span>
