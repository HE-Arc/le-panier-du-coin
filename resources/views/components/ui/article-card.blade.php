@props(['article'])

<a href="{{ route('articles.show', $article) }}" class="group flex flex-col overflow-hidden rounded-2xl border border-ink/10 bg-paper shadow-soft transition hover:-translate-y-0.5 hover:shadow-lift">
    <div class="relative aspect-[4/3] overflow-hidden bg-sage-100">
        @if ($article->primaryPicture)
            <img src="{{ asset('storage/' . $article->primaryPicture->image_path) }}"
                 alt="{{ $article->title }}"
                 class="h-full w-full object-cover">
        @endif
        <span class="absolute left-3 top-3 rounded-full bg-paper/90 px-2.5 py-1 text-[11px] font-semibold text-ink/70">{{ $article->category?->title }}</span>
    </div>
    <div class="flex flex-1 flex-col p-4">
        <div class="flex items-start justify-between gap-3">
            <h3 class="font-display font-semibold leading-snug text-ink group-hover:text-terracotta-600">{{ $article->title }}</h3>
            <p class="shrink-0 font-semibold text-terracotta-600">{{ number_format((float) $article->price, 0, ',', ' ') }}&nbsp;€</p>
        </div>
        <p class="mt-1 text-sm text-ink/60">{{ $article->seller?->name }} · {{ $article->location }}</p>
        <div class="mt-auto flex items-center justify-between pt-3 text-xs text-ink/60">
            @isset($meta)
                {{ $meta }}
            @else
                <span class="flex items-center gap-1">
                    {{ $article->condition->label() }}
                </span>
                <span>{{ $article->published_at?->diffForHumans() ?? 'non publié' }}</span>
            @endisset
        </div>
    </div>
</a>
