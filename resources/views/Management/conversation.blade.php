@extends("layout.app")
@section('title', "Discussion")
@section("content")
    @php
        $dashboardRoute = $isSeller ? 'dashboard.seller' : 'dashboard.buyer';
    @endphp

        <!-- ============================ EN-TÊTE DE LA DISCUSSION ============================ -->
    <section class="border-b border-ink/10 bg-paper">
        <div class="mx-auto max-w-3xl px-4 py-6 sm:py-8">
            <nav aria-label="Fil d'Ariane" class="text-xs text-ink/55">
                <ol class="flex flex-wrap items-center gap-1.5">
                    <li><a href="{{ route('home') }}" class="hover:text-terracotta-600">Accueil</a></li>
                    <li aria-hidden="true">›</li>
                    <li><a href="{{ route($dashboardRoute) }}" class="hover:text-terracotta-600">Tableau de bord</a></li>
                    <li aria-hidden="true">›</li>
                    <li aria-current="page" class="font-semibold text-ink/75">Discussion</li>
                </ol>
            </nav>

            <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                <div class="flex min-w-0 items-center gap-3">
                    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-sage-100 font-display text-base font-bold text-sage-700" aria-hidden="true">
                        {{ Str::upper(Str::substr($interlocutor?->name ?? '?', 0, 1)) }}
                    </span>
                    <div class="min-w-0">
                        <h1 class="font-display text-xl font-bold text-ink">{{ $interlocutor?->name ?? 'Utilisateur supprimé' }}</h1>
                        <p class="text-sm text-ink/60">
                            @if ($demande)
                                {{ $isSeller ? 'Auteur de la demande' : 'A répondu à ta demande' }}
                            @else
                                {{ $isSeller ? 'Acheteur intéressé' : 'Vendeur' }}
                            @endif
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap gap-2">
                    @if ($demande)
                        <a href="{{ $isSeller ? route('requests.index') : route('requests.answers', $demande) }}"
                           class="flex items-center gap-2 rounded-xl border border-ink/10 bg-cream px-3 py-2 transition hover:border-terracotta-300">
                        <span class="min-w-0">
                            <span class="block text-xs text-ink/55">Demande</span>
                            <span class="block max-w-[14rem] truncate text-sm font-semibold text-ink">{{ $demande->title }}</span>
                        </span>
                        </a>
                    @endif
                    @if ($article)
                        <a href="{{ route('articles.show', $article) }}"
                           class="flex items-center gap-3 rounded-xl border border-ink/10 bg-cream px-3 py-2 transition hover:border-terracotta-300">
                        <span class="min-w-0">
                            <span class="block max-w-[14rem] truncate text-sm font-semibold text-ink">{{ $article->title }}</span>
                            <span class="text-xs text-ink/55">{{ $article->status->label() }}</span>
                        </span>
                            <span class="shrink-0 text-sm font-semibold text-terracotta-600">{{ number_format((float) $article->price, 0, ',', ' ') }}&nbsp;€</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- ============================ MESSAGES ============================ -->
    <section class="mx-auto max-w-3xl px-4 py-8">
        <ol class="space-y-4" aria-label="Messages">
            @forelse ($conversation->messages as $message)
                @php $mine = $message->sender_id === auth()->id(); @endphp
                <li @if ($loop->last) id="dernier-message" @endif class="flex {{ $mine ? 'justify-end' : 'justify-start' }}">
                    <div class="max-w-[85%] sm:max-w-[70%]">
                        <p class="whitespace-pre-line rounded-2xl px-4 py-3 text-sm leading-relaxed shadow-soft
                                  {{ $mine ? 'rounded-br-md bg-terracotta-500 text-paper' : 'rounded-bl-md border border-ink/10 bg-paper text-ink' }}">{{ $message->body }}</p>
                        <p class="mt-1 text-xs text-ink/50 {{ $mine ? 'text-right' : '' }}">
                            {{ $mine ? 'Toi' : ($interlocutor?->name ?? 'Utilisateur') }}
                            · {{ $message->created_at->diffForHumans() }}
                            @if ($mine && $message->read_at)
                                · Lu
                            @endif
                        </p>
                    </div>
                </li>
            @empty
                <li class="rounded-2xl border border-dashed border-ink/15 bg-paper p-8 text-center text-sm text-ink/60">
                    Aucun message pour l'instant. Écris le premier&nbsp;!
                </li>
            @endforelse
        </ol>

        <!-- ---------- Formulaire de réponse ---------- -->
        <form method="POST" action="{{ route('conversations.reply', $conversation) }}"
              class="mt-8 rounded-2xl border border-ink/10 bg-paper p-4 shadow-soft">
            @csrf
            <label for="body" class="sr-only">Ton message</label>
            <textarea id="body" name="body" rows="3" required maxlength="2000"
                      placeholder="Écris ta réponse…"
                      class="w-full resize-y rounded-xl border border-ink/15 bg-cream px-4 py-3 text-sm leading-relaxed text-ink placeholder:text-ink/45 focus:border-terracotta-400 focus:outline-none focus:ring-2 focus:ring-terracotta-200">{{ old('body') }}</textarea>
            <div class="mt-3 flex items-center justify-between gap-3">
                <a href="{{ route($dashboardRoute) }}" class="text-sm font-semibold text-ink/60 hover:text-ink">← Retour</a>
                <button type="submit" class="rounded-xl bg-terracotta-500 px-5 py-2.5 text-sm font-semibold text-paper shadow-soft transition hover:bg-terracotta-600">
                    Envoyer
                </button>
            </div>
        </form>
    </section>
@endsection
