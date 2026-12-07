@props(['title', 'description' => null])

<section {{ $attributes->merge(['class' => 'rounded-2xl border border-terracotta-200 bg-terracotta-50 p-5']) }}>
    <h2 class="font-display text-lg font-bold text-terracotta-800">{{ $title }}</h2>
    @if ($description)
        <p class="mt-1 text-sm text-terracotta-700">{{ $description }}</p>
    @endif
    {{ $slot }}
</section>
