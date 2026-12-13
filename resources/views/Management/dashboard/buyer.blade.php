@extends("layout.app")
@section('title', "Tableau de bord acheteur")
@section("content")
    @include('Management.dashboard._header', ['mode' => 'buyer'])

    <!-- ============================ PANNEAU ACHETEUR ============================ -->
    <section aria-label="Tableau de bord acheteur" class="mx-auto max-w-6xl px-4 py-10">

        <!-- Chiffres clés acheteur -->
        <dl class="grid gap-3 sm:grid-cols-3">
            <div class="rounded-2xl border border-ink/10 bg-paper p-4 shadow-soft">
                <dd class="font-display text-2xl font-bold text-ink">{{ $purchases->count() }}</dd>
                <dt class="mt-1 text-sm text-ink/60">achats en cours</dt>
            </div>
            <div class="rounded-2xl border border-ink/10 bg-paper p-4 shadow-soft">
                <dd class="font-display text-2xl font-bold text-ink">{{ $requests->count() }}</dd>
                <dt class="mt-1 text-sm text-ink/60">demande déposée</dt>
            </div>
            <div class="rounded-2xl border border-ink/10 bg-paper p-4 shadow-soft">
                <dd class="font-display text-2xl font-bold text-terracotta-600">{{ $unreadMessagesCount }}</dd>
                <dt class="mt-1 text-sm text-ink/60">messages non lus</dt>
            </div>
        </dl>

        <!-- Mes achats en cours -->
        <section class="mt-10" aria-labelledby="titre-achats">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h2 id="titre-achats" class="font-display text-2xl font-bold tracking-tight text-ink sm:text-3xl">Mes achats en cours</h2>
                    <p class="mt-1.5 text-sm text-ink/60">Les objets pour lesquels une discussion est ouverte.</p>
                </div>
                <a href="{{ route('search') }}" class="text-sm font-semibold text-terracotta-600 hover:text-terracotta-700">Parcourir les annonces <span aria-hidden="true">→</span></a>
            </div>

            <ul class="mt-6 space-y-3">
                @forelse ($purchases as $purchase)
                    @php
                        $article = $purchase->article;
                        $status = $purchase->purchaseStatusFor($user);
                    @endphp
                    <li class="flex flex-col gap-4 rounded-2xl border border-ink/10 bg-paper p-4 shadow-soft sm:flex-row sm:items-center">
                        <span class="grid h-14 w-14 shrink-0 place-items-center rounded-xl bg-sage-100 font-display text-xl font-bold text-sage-700" aria-hidden="true">
                            {{ Str::upper(Str::substr($article->title, 0, 1)) }}
                        </span>
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-display font-semibold text-ink">{{ $article->title }}</h3>
                                <x-ui.badge size="xs" :class="$status['classes']">{{ $status['label'] }}</x-ui.badge>
                                @if ($purchase->unread_count)
                                    <span class="rounded-full bg-terracotta-500 px-2 py-0.5 text-[11px] font-bold text-paper">{{ $purchase->unread_count }} non {{ Str::plural('lu', $purchase->unread_count) }}</span>
                                @endif
                            </div>
                            <p class="mt-1 text-sm text-ink/60">
                                <span class="font-semibold text-terracotta-600">{{ number_format((float) $article->price, 0, ',', ' ') }}&nbsp;€</span>
                                · {{ $article->seller?->name }}
                                · {{ $article->location }}
                                @if ($purchase->latestMessage)
                                    · dernier message {{ $purchase->latestMessage->created_at->diffForHumans() }}
                                @endif
                            </p>
                        </div>
                        <a href="{{ route('conversations.show', $purchase) }}" class="shrink-0 rounded-xl border border-ink/15 bg-paper px-4 py-2.5 text-center text-sm font-semibold text-ink transition hover:border-ink/30">Voir la discussion</a>
                    </li>
                @empty
                    <li class="rounded-2xl border border-dashed border-ink/15 bg-paper p-6 text-center text-sm text-ink/60">
                        Aucun achat en cours pour l'instant.
                    </li>
                @endforelse
            </ul>
        </section>

        <!-- Mes demandes -->
        <section class="mt-10" aria-labelledby="titre-demandes">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <h2 id="titre-demandes" class="font-display text-2xl font-bold tracking-tight text-ink sm:text-3xl">Mes demandes</h2>
                <a href="{{ route('requests.create') }}" class="text-sm font-semibold text-terracotta-600 hover:text-terracotta-700">Déposer une demande <span aria-hidden="true">→</span></a>
            </div>

            <div class="mt-5 space-y-3">
                @forelse ($requests as $demande)
                    <div class="rounded-2xl border border-ink/10 bg-cream p-4 sm:p-5">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="font-display font-semibold text-ink">{{ $demande->title }}</h3>
                                    <x-ui.badge size="xs" :class="$demande->status->badgeClasses()">{{ $demande->status->label() }}</x-ui.badge>
                                    @if ($demande->unread_count)
                                        <span class="rounded-full bg-terracotta-500 px-2 py-0.5 text-[11px] font-bold text-paper">{{ $demande->unread_count }} non {{ Str::plural('lu', $demande->unread_count) }}</span>
                                    @endif
                                </div>
                                <p class="mt-1 text-sm text-ink/60">
                                    Déposée le {{ ($demande->published_at ?? $demande->created_at)->translatedFormat('j F') }}
                                    · {{ $demande->location }}
                                    · {{ $demande->answers_count }} {{ Str::plural('réponse', $demande->answers_count) }}
                                </p>
                            </div>
                            <x-ui.badge size="sm" class="bg-sage-100 text-sage-700">Budget {{ (float) $demande->budget }}&nbsp;€</x-ui.badge>
                        </div>
                        <div class="mt-4 flex flex-wrap gap-3">
                            <a href="{{ route('requests.edit', $demande) }}" class="rounded-xl bg-sage-500 px-4 py-2.5 text-sm font-semibold text-paper transition hover:bg-sage-600">Gérer</a>
                            @can('delete',$demande)
                                <form method="POST" action="{{route('requests.destroy',$demande)}}" onsubmit="return confirm('Supprimer définitevement cette demande ? Cette action est irréversible.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-xl border border-terracotta-200 px-4 py-2.5 text-sm font-semibold text-terracotta-600 transition hover:bg-terracotta-50">Supprimer</button>
                                </form>
                            @endcan
                            @forelse ($demande->conversations as $conversation)
                                <a href="{{ route('conversations.show', $conversation) }}"
                                   class="rounded-xl border border-ink/15 bg-paper px-4 py-2.5 text-sm font-semibold text-ink transition hover:border-ink/30">
                                    Voir la réponse
                                    @if ($demande->conversations->count() > 1)
                                        de {{ $conversation->otherParticipant($user)?->name ?? 'ce vendeur' }}
                                    @endif
                                </a>
                            @empty
                                <span class="rounded-xl border border-dashed border-ink/15 px-4 py-2.5 text-sm font-semibold text-ink/40">
                                    Pas encore de réponse
                                </span>
                            @endforelse
                        </div>
                    </div>
                @empty
                    <p class="rounded-2xl border border-dashed border-ink/15 bg-paper p-6 text-center text-sm text-ink/60">
                        Tu n'as encore déposé aucune demande.
                        <a href="{{ route('requests.create') }}" class="font-semibold text-terracotta-600 hover:text-terracotta-700">Déposer une demande <span aria-hidden="true">→</span></a>
                    </p>
                @endforelse
            </div>
        </section>

        <!-- Suppression de compte -->
        <x-ui.deletion-card title="Se désinscrire" description="Supprime définitivement ton compte." class="mt-10">
            <form method="POST" action="{{ route('profile.destroy') }}" class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-end" onsubmit="return confirm('Supprimer définitivement ton compte, tes annonces et tes demandes ? Cette action est irréversible.')">
                @csrf
                @method('DELETE')
                <div class="flex-1">
                    <label for="delete-password" class="mb-1.5 block text-sm font-semibold text-ink">Mot de passe</label>
                    <input id="delete-password" name="password" type="password" required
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
    </section>
@endsection
