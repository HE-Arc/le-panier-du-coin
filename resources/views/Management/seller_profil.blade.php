@extends("layout.app")
@section('title', "Profil vendeur")
@section("content")
    <!-- ============================ EN-TÊTE PROFIL ============================ -->
    <section class="border-b border-ink/10 bg-cream">
        <div class="mx-auto max-w-6xl px-4 py-8 sm:py-12">
            <div class="rounded-3xl border border-ink/10 bg-paper p-5 shadow-soft sm:p-8">
                <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                    <div class="flex items-start gap-4 sm:gap-5">
                        <span class="grid h-16 w-16 shrink-0 place-items-center rounded-full bg-terracotta-100 font-display text-2xl font-bold text-terracotta-700 sm:h-20 sm:w-20 sm:text-3xl" aria-hidden="true">
                            {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                        </span>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h1 class="font-display text-2xl font-bold tracking-tight text-ink sm:text-3xl">{{ $user->name }}</h1>
                                @if ($user->is_verified)
                                    <x-ui.badge size="sm" class="inline-flex items-center gap-1.5 bg-sage-100 text-sage-700">
                                        <span class="text-sage-600" aria-hidden="true">✓</span> Habitant vérifié
                                    </x-ui.badge>
                                @endif
                            </div>
                            <p class="mt-1.5 text-sm text-ink/60">
                                {{ $user->neighborhood ?? 'Quartier non renseigné' }} · Membre depuis {{ $user->created_at->translatedFormat('F Y') }}
                            </p>
                            @if ($user->bio)
                                <p class="mt-3 max-w-md text-sm leading-relaxed text-ink/65">{{ $user->bio }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="flex flex-col gap-4 lg:items-end">
                        <div class="rounded-2xl border border-ink/10 bg-cream px-5 py-4 text-center lg:min-w-[13rem]">
                            @if ($stats['rating'] !== null)
                                <p class="flex items-center justify-center gap-2 font-display text-4xl font-bold text-ink">
                                    <span class="text-amber-500" aria-hidden="true">★</span>{{ number_format($stats['rating'], 1, ',', ' ') }}
                                    <span class="text-lg font-semibold text-ink/50">/ 5</span>
                                </p>
                                <a href="#avis" class="mt-1 block text-sm font-semibold text-terracotta-600 hover:text-terracotta-700">{{ $stats['reviews'] }} avis</a>
                            @else
                                <p class="font-display text-sm font-semibold text-ink/60">Pas encore d'avis</p>
                            @endif
                        </div>
                        <div class="flex flex-col gap-2 sm:flex-row lg:w-full lg:flex-col">
                            <x-ui.button variant="secondary" size="sm" href="#annonces">Voir ses annonces</x-ui.button>
                        </div>
                    </div>
                </div>

                <!-- Statistiques -->
                <dl class="mt-7 grid grid-cols-2 gap-3 border-t border-ink/10 pt-6 sm:grid-cols-4">
                    <div class="rounded-2xl bg-cream px-3 py-4 text-center">
                        <dd class="font-display text-2xl font-bold text-ink">{{ $stats['online'] }}</dd>
                        <dt class="mt-1 text-xs text-ink/60">annonces en ligne</dt>
                    </div>
                    <div class="rounded-2xl bg-cream px-3 py-4 text-center">
                        <dd class="font-display text-2xl font-bold text-ink">{{ $stats['views'] }}</dd>
                        <dt class="mt-1 text-xs text-ink/60">vues cumulées</dt>
                    </div>
                    <div class="rounded-2xl bg-cream px-3 py-4 text-center">
                        <dd class="font-display text-2xl font-bold text-ink">{{ $stats['reviews'] }}</dd>
                        <dt class="mt-1 text-xs text-ink/60">avis reçus</dt>
                    </div>
                    <div class="rounded-2xl bg-cream px-3 py-4 text-center">
                        <dd class="font-display text-2xl font-bold text-ink">{{ $stats['rating'] !== null ? number_format($stats['rating'], 1, ',', ' ') : '—' }}</dd>
                        <dt class="mt-1 text-xs text-ink/60">note moyenne</dt>
                    </div>
                </dl>
            </div>
        </div>
    </section>

    <!-- ============================ ONGLETS ============================ -->
    <section class="mx-auto max-w-6xl px-4 pt-8">
        <nav aria-label="Sections du profil" class="flex gap-1 border-b border-ink/10">
            <a href="#annonces" class="rounded-t-lg border-b-2 border-terracotta-500 px-4 py-3 text-sm font-semibold text-terracotta-700">Ses annonces ({{ $stats['online'] }})</a>
            <a href="#avis" class="rounded-t-lg border-b-2 border-transparent px-4 py-3 text-sm font-medium text-ink/60 hover:text-ink">Ses avis ({{ $stats['reviews'] }})</a>
        </nav>
    </section>

    <!-- ============================ ANNONCES ============================ -->
    <section id="annonces" class="mx-auto max-w-6xl px-4 py-8">
        <h2 class="sr-only">Les annonces de {{ $user->name }}</h2>
        @if ($articles->isEmpty())
            <p class="py-10 text-center text-sm text-ink/60">Aucune annonce en ce moment.</p>
        @else
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($articles as $article)
                    <x-ui.article-card :article="$article" />
                @endforeach
            </div>
        @endif
    </section>

    <!-- ============================ AVIS ============================ -->
    <section id="avis" class="mx-auto max-w-6xl px-4 pb-10 pt-6">
        <div>
            <h2 class="font-display text-2xl font-bold tracking-tight text-ink sm:text-3xl">Ce qu'en disent les acheteurs</h2>
            @if ($stats['reviews'] > 0)
                <p class="mt-1.5 text-sm text-ink/60">{{ $stats['reviews'] }} avis, tous liés à une vente réelle.</p>
            @endif
        </div>

        @if ($reviews->isEmpty())
            <p class="py-10 text-center text-sm text-ink/60">Aucun avis pour le moment.</p>
        @else
            <ul class="mt-7 grid gap-5 sm:grid-cols-2">
                @foreach ($reviews as $review)
                    <li class="rounded-2xl border border-ink/10 bg-paper p-5 shadow-soft">
                        <div class="flex items-center justify-between gap-3">
                            <span aria-hidden="true">
                                @for ($i = 1; $i <= 5; $i++)
                                    <span class="{{ $i <= $review->rating ? 'text-amber-500' : 'text-ink/30' }}">★</span>
                                @endfor
                            </span>
                            <span class="sr-only">Note de {{ $review->rating }} sur 5</span>
                            <span class="text-xs text-ink/55">{{ $review->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="mt-3 text-sm leading-relaxed {{ $review->comment ? 'text-ink/70' : 'italic text-ink/55' }}">{{ $review->comment ?? 'Aucun commentaire laissé.' }}</p>
                        <p class="mt-3 text-sm font-semibold text-ink">{{ $review->reviewer?->name ?? 'Utilisateur supprimé' }}</p>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    <!-- ============================ RÉPUTATION ============================ -->
    <section class="mx-auto max-w-6xl px-4 pb-16">
        <div class="relative overflow-hidden rounded-3xl bg-sage-700 px-6 py-10 text-center sm:px-12 sm:py-14">
            <p class="text-xs font-bold uppercase tracking-[0.15em] text-sage-200">La réputation fait le marché</p>
            <h2 class="mx-auto mt-4 max-w-2xl font-display text-2xl font-bold tracking-tight text-white sm:text-3xl">
                Chaque avis est lié à une transaction réelle.
            </h2>
            <div class="mx-auto mt-5 flex max-w-xl items-start gap-3 rounded-2xl bg-white/10 p-4 text-left backdrop-blur">
                <span class="text-amber-300" aria-hidden="true">★★★★★</span>
                <p class="text-sm leading-relaxed text-sage-50/90">
                    «&nbsp;Une note ne peut être déposée qu'après une vente confirmée&nbsp;: pas d'avis acheté, pas d'avis inventé.&nbsp;»
                    <span class="mt-1 block text-xs text-sage-200">— L'équipe du Panier du coin</span>
                </p>
            </div>
            <div class="mt-6 flex flex-wrap justify-center gap-3">
                <a href="{{ route('articles.create') }}" class="rounded-xl bg-paper px-5 py-2.5 text-sm font-semibold text-sage-800 transition hover:bg-cream">
                    Publier à mon tour
                </a>
                <a href="{{ route('requests.index') }}" class="rounded-xl border border-white/25 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-white/10">
                    Voir les demandes ouvertes
                </a>
            </div>
        </div>
    </section>
@endsection
