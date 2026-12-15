@props(['label' => null, 'checked' => false])

<label class="flex items-center gap-2.5 text-sm text-ink/75">
    <input type="checkbox" @checked($checked) {{ $attributes->merge(['class' => 'h-4 w-4 rounded border-ink/25 text-terracotta-500 focus:ring-terracotta-300']) }}>
    {{ $label ?? $slot }}
</label>
