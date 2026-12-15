@props(['type' => 'text', 'rounded' => 'xl'])

@php
    $roundedClass = match ($rounded) {
        'l' => 'rounded-l-xl',
        'r' => 'rounded-r-xl',
        'none' => '',
        default => 'rounded-xl',
    };
@endphp

<input type="{{ $type }}" {{ $attributes->merge(['class' => "w-full min-w-0 max-w-full {$roundedClass} border border-ink/15 bg-cream px-4 py-3 text-sm text-ink placeholder:text-ink/45 focus:border-terracotta-400 focus:outline-none focus:ring-2 focus:ring-terracotta-200"]) }}>
