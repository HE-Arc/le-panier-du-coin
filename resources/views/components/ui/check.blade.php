@props(['type' => 'checkbox', 'label' => null, 'checked' => false])

@php
    $inputClasses = 'h-4 w-4 border-ink/25 text-terracotta-500 focus:ring-terracotta-300';

    if ($type === 'checkbox') {
        $inputClasses .= ' rounded';
    }
@endphp

<label class="flex items-center gap-2.5 text-sm text-ink/75">
    <input type="{{ $type }}" @checked($checked) {{ $attributes->merge(['class' => $inputClasses]) }}>
    {{ $label ?? $slot }}
</label>
