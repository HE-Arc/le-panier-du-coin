@extends("layout.app")
@section('title', "Tableau de bord vendeur")
@section("content")
    @include('Management.dashboard._header', ['mode' => 'seller'])

    @php
        // Classes Tailwind des badges de statut (clé = valeur de l'enum ArticleStatus)
        $statusBadges = [
            'available' => 'bg-sage-100 text-sage-700',
            'reserved' => 'bg-amber-100 text-amber-700',
            'sold' => 'bg-terracotta-100 text-terracotta-700',
            'draft' => 'bg-ink/10 text-ink/60',
        ];


    @endphp

    <section aria-label="Tableau de bord vendeur" class="mx-auto max-w-6xl px-4 py-10">

        <!-- Chiffres clés vendeur-->
        <div class="grid gap-3 sm:grid-cols-[1fr_auto] sm:items-center">
            <dl class="grid gap-3 sm:grid-cols-3">
                <div class="rounded-2xl border border-ink/10 bg-paper p-4 shadow-soft">
                    <dd class="font-display text-2xl font-bold text-ink">{{ $activeArticlesCount }}</dd>
                    <dt class="mt-1 text-sm text-ink/60">annonce{{ $activeArticlesCount > 1 ? 's' : '' }} active{{ $activeArticlesCount > 1 ? 's' : '' }}</dt>
                </div>
                <div class="rounded-2xl border border-ink/10 bg-paper p-4 shadow-soft">
                    <dd class="font-display text-2xl font-bold text-ink">{{ $viewCounterMonthly }}</dd>
                    <dt class="mt-1 text-sm text-ink/60">vues ce mois</dt>
                </div>
                <div class="rounded-2xl border border-ink/10 bg-paper p-4 shadow-soft">
                    <dd class="font-display text-2xl font-bold text-ink">
                        {{ $averageRating ? number_format($averageRating, 1, ',', ' ') : '—' }}&nbsp;<span class="text-lg text-amber-500" aria-hidden="true">★</span>
                    </dd>
                    <dt class="mt-1 text-sm text-ink/60">note moyenne</dt>
                </div>
            </dl>
        </div>
        <!-- ============================ MES ANNONCES ============================ -->
        <section aria-labelledby="titre-annonces" class="mx-auto max-w-6xl px-4 py-10">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h2 id="titre-annonces" class="font-display text-2xl font-bold tracking-tight text-ink sm:text-3xl">Mes annonces</h2>
                    <p class="mt-1.5 text-sm text-ink/60">
                        {{ $articles->count() }} annonce{{ $articles->count() > 1 ? 's' : '' }} sur ton compte.
                    </p>
                </div>
                <a href="{{ route('articles.create') }}" class="text-sm font-semibold text-terracotta-600 hover:text-terracotta-700">Nouvelle annonce <span aria-hidden="true">→</span></a>
            </div>

            <!-- Version desktop : tableau -->
            <div class="mt-6 hidden overflow-hidden rounded-2xl border border-ink/10 bg-paper shadow-soft md:block">
                <table class="w-full text-left text-sm">
                    <caption class="sr-only">Mes annonces : titre, prix, statut, vues, messages et actions</caption>
                    <thead class="border-b border-ink/10 bg-cream text-xs font-bold uppercase tracking-[0.08em] text-ink/55">
                    <tr>
                        <th scope="col" class="px-4 py-3">Titre</th>
                        <th scope="col" class="px-4 py-3">Prix</th>
                        <th scope="col" class="px-4 py-3">Statut</th>
                        <th scope="col" class="px-4 py-3">Vues</th>
                        <th scope="col" class="px-4 py-3">Messages</th>
                        <th scope="col" class="px-4 py-3 text-right">Actions</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-ink/10">
                    @forelse($articles as $article)
                        <tr class="hover:bg-cream/60">
                            <th scope="row" class="px-4 py-3.5 font-display font-semibold text-ink">
                                <a href="{{ route('articles.show', $article) }}" class="hover:text-terracotta-600">{{ $article->title }}</a>
                            </th>
                            <td class="px-4 py-3.5 font-semibold text-terracotta-600">{{ number_format((float) $article->price, 0, ',', ' ') }}&nbsp;€</td>
                            <td class="px-4 py-3.5">
                            <x-ui.badge size="sm" :class="$statusBadges[$article->status->value] ?? ''">
                                {{ $article->status->label() }}
                            </x-ui.badge>
                            </td>
                            <td class="px-4 py-3.5 text-ink/70">{{ $article->views }}</td>
                            <td class="px-4 py-3.5 text-ink/70">{{ $article->conversations->sum('messages_count') }}</td>
                            <td class="px-4 py-3.5 text-right">
                                <a href="{{ route('articles.show', $article) }}" class="font-semibold text-terracotta-600 hover:text-terracotta-700">Voir</a>
                                <span class="mx-1 text-ink/25" aria-hidden="true">·</span>
                                <a href="{{ route('articles.edit', $article) }}" class="font-semibold text-ink/70 hover:text-ink">Éditer</a>
                                <form method="POST" action="{{ route('articles.destroy', $article) }}" class="inline"
                                        onsubmit="return confirm('Supprimer définitivement cette annonce ? Cette action est irréversible.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-semibold text-ink/70 hover:text-ink">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-sm text-ink/60">
                                Tu n'as encore aucune annonce. <a href="{{ route('articles.create') }}" class="font-semibold text-terracotta-600 hover:text-terracotta-700">Publier une annonce</a>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Version mobile : cartes empilées -->
            <ul class="mt-6 space-y-3 md:hidden">
                @forelse($articles as $article)
                    <li class="rounded-2xl border border-ink/10 bg-paper p-4 shadow-soft">
                        <div class="flex items-start justify-between gap-3">
                            <h3 class="font-display font-semibold text-ink">
                                <a href="{{ route('articles.show', $article) }}" class="hover:text-terracotta-600">{{ $article->title }}</a>
                            </h3>
                            <p class="shrink-0 font-semibold text-terracotta-600">{{ number_format((float) $article->price, 0, ',', ' ') }}&nbsp;€</p>
                        </div>
                        <p class="mt-2">
                        <x-ui.badge size="sm" :class="$statusBadges[$article->status->value] ?? ''">
                            {{ $article->status->label() }}
                        </x-ui.badge>
                        </p>
                        <dl class="mt-3 flex gap-5 text-sm text-ink/65">
                            <div><dt class="inline">Vues&nbsp;: </dt><dd class="inline font-semibold text-ink/80">{{ $article->views }}</dd></div>
                            <div><dt class="inline">Messages&nbsp;: </dt><dd class="inline font-semibold text-ink/80">{{ $article->conversations->sum('messages_count') }}</dd></div>
                        </dl>
                        <a href="{{ route('articles.show', $article) }}" class="mt-3 inline-block rounded-xl border border-ink/15 px-4 py-2 text-sm font-semibold text-ink transition hover:border-ink/30">Voir l'annonce</a>
                        <a href="{{ route('articles.edit', $article) }}" class="mt-3 ml-2 inline-block rounded-xl border border-ink/15 px-4 py-2 text-sm font-semibold text-ink/70 transition hover:border-ink/30 hover:text-ink">Éditer</a>
                        <form method="POST" action="{{route('articles.destroy', $article)}}" class="mt-3 ml-2 inline-block" onsubmit="return confirm('Supprimer définitevement cette annonce ? Cette action est irréversible.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-xl border border-terracotta-200 px-4 py-2 text-sm font-semibold text-terracotta-600 transition hover:bg-terracotta-50">Supprimer</button>
                        </form>
                    </li>
                @empty
                    <li class="rounded-2xl border border-dashed border-ink/15 bg-paper p-6 text-center text-sm text-ink/60">
                        Tu n'as encore aucune annonce.
                    </li>
                @endforelse
            </ul>
        </section>

        <!-- Messages entrants -->
        <section class="mx-auto mt-10 max-w-6xl px-4" aria-labelledby="titre-messages">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <h2 id="titre-messages" class="font-display text-2xl font-bold tracking-tight text-ink sm:text-3xl">Messages entrants</h2>
                @if ($unreadIncomingCount)
                    <span class="text-sm font-semibold text-terracotta-600">{{ $unreadIncomingCount }} non {{ Str::plural('lu', $unreadIncomingCount) }}</span>
                @endif
            </div>

            <ul class="mt-6 space-y-3">
                @forelse ($incoming as $conversation)
                    @php
                        $buyer = $conversation->otherParticipant(auth()->user());
                        $last = $conversation->latestMessage;
                    @endphp
                    <li>
                        <a href="{{ route('conversations.show', $conversation) }}"
                           class="flex gap-3 rounded-2xl border border-ink/10 bg-paper p-4 shadow-soft transition hover:border-terracotta-300">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-sage-100 text-sm font-bold text-sage-700" aria-hidden="true">
                            {{ Str::upper(Str::substr($buyer?->name ?? '?', 0, 2)) }}
                        </span>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                                    <h3 class="text-sm font-semibold text-ink">{{ $buyer?->name ?? 'Utilisateur supprimé' }}</h3>
                                    <span class="text-xs text-ink/50">· {{ $conversation->article?->title ?? 'Demande : ' . $conversation->request?->title }}</span>
                                    @if ($conversation->unread_count)
                                        <span class="ml-auto rounded-full bg-terracotta-500 px-2 py-0.5 text-[11px] font-bold text-paper">{{ $conversation->unread_count }} non {{ Str::plural('lu', $conversation->unread_count) }}</span>
                                    @endif
                                </div>
                                <p class="mt-1 truncate text-sm text-ink/65">
                                    @if ($last?->sender_id === auth()->id())<span class="text-ink/45">Toi&nbsp;:</span>@endif
                                    {{ $last?->body }}
                                </p>
                                <p class="mt-1 text-xs text-ink/50">{{ $last?->created_at->diffForHumans() }}</p>
                            </div>
                        </a>
                    </li>
                @empty
                    <li class="rounded-2xl border border-dashed border-ink/15 bg-paper p-6 text-center text-sm text-ink/60">
                        Aucun message reçu pour l'instant.
                    </li>
                @endforelse
            </ul>
        </section>


        <!-- Se désinscrire -->
        <x-ui.deletion-card title="Se désinscrire" description="Supprime définitivement ton compte." class="mx-auto mt-10 max-w-6xl">
            <form method="POST" action="{{ route('profile.destroy') }}" class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-end" onsubmit="return confirm('Supprimer définitivement ton compte, tes annonces et tes demandes ? Cette action est irréversible.')">
                @csrf
                @method('DELETE')
                <div class="flex-1">
                    <label for="delete-password-seller" class="mb-1.5 block text-sm font-semibold text-ink">Mot de passe</label>
                    <input id="delete-password-seller" name="password" type="password" required
                           class="w-full rounded-xl border border-ink/15 bg-cream px-4 py-3 text-sm text-ink focus:border-terracotta-400 focus:outline-none focus:ring-2 focus:ring-terracotta-200">
                    @error('password')
                    <p class="mt-1 text-xs text-terracotta-600">{{ $message }}</p>
                    @enderror
                </div>
                <x-ui.button size="sm">
                    Supprimer mon compte
                </x-ui.button>
            </form>
        </x-ui.deletion-card>
@endsection
