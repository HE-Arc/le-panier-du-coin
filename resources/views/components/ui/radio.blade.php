@props(['label' => null, 'checked' => false])

<label class="flex items-center gap-2.5 text-sm text-ink/75">
    <input type="radio" @checked($checked) {{ $attributes->merge(['class' => 'h-4 w-4 border-ink/25 text-terracotta-500 focus:ring-terracotta-300']) }}>
    {{ $label ?? $slot }}
</label>
