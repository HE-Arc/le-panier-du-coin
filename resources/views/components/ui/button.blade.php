@props(['variant' => 'primary', 'size' => 'md', 'type' => 'submit', 'href' => null])

@php
    $padding = $size === 'sm' ? 'px-5 py-3' : 'px-6 py-3';

    $classes = match ($variant) {
        'secondary' => "rounded-xl border border-ink/15 bg-paper {$padding} text-center text-sm font-semibold text-ink transition hover:border-ink/30",
        'ghost' => 'rounded-xl px-3 py-2 text-sm font-medium text-ink/70 transition hover:bg-cream hover:text-terracotta-700',
        default => "rounded-xl bg-terracotta-500 {$padding} text-center text-sm font-semibold text-paper shadow-soft transition hover:bg-terracotta-600",
    };
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@endif
