@props(['items' => [], 'size' => 'xs'])

<nav aria-label="Fil d'Ariane" @class([
    'text-xs text-ink/55' => $size === 'xs',
    'text-sm text-ink/60' => $size === 'sm',
])>
    <ol @class([
        'flex flex-wrap items-center gap-1.5' => $size === 'xs',
        'flex flex-wrap items-center gap-x-2 gap-y-1' => $size === 'sm',
    ])>
        @foreach ($items as $item)
            <li>
                @if (! empty($item['url']))
                    <a href="{{ $item['url'] }}" class="hover:text-terracotta-600">{{ $item['label'] }}</a>
                @else
                    <span @class([
                        'font-semibold text-ink/75' => $size === 'xs',
                        'font-medium text-ink' => $size === 'sm',
                    ]) aria-current="page">{{ $item['label'] }}</span>
                @endif
            </li>

            @unless ($loop->last)
                <li aria-hidden="true">›</li>
            @endunless
        @endforeach
    </ol>
</nav>
