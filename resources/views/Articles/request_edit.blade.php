@extends("layout.app")
@section('title', "Gérer la demande")
@section("content")
    @php
        $champ = 'mt-3 w-full rounded-xl border border-ink/15 bg-cream px-4 py-3 text-sm text-ink placeholder:text-ink/45 focus:border-terracotta-400 focus:outline-none focus:ring-2 focus:ring-terracotta-200';
    @endphp

        <!-- ============================ TÊTE DE FORMULAIRE ============================ -->
    <section class="border-b border-ink/10 bg-paper">
        <div class="mx-auto max-w-3xl px-4 py-8 sm:py-10">
            <nav aria-label="Fil d'Ariane" class="text-xs text-ink/55">
                <ol class="flex flex-wrap items-center gap-1.5">
                    <li><a href="{{ route('home') }}" class="hover:text-terracotta-600">Accueil</a></li>
                    <li aria-hidden="true">›</li>
                    <li><a href="{{ route('dashboard.buyer') }}" class="hover:text-terracotta-600">Mes demandes</a></li>
                    <li aria-hidden="true">›</li>
                    <li aria-current="page" class="font-semibold text-ink/75">Gérer la demande</li>
                </ol>
            </nav>

            <div class="mt-3 flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h1 class="font-display text-3xl font-bold tracking-tight text-ink sm:text-4xl">Gérer la demande</h1>
                    <p class="mt-2 text-sm text-ink/65">Mets à jour les informations de «&nbsp;{{ $demande->title }}&nbsp;».</p>
                </div>
                <span class="rounded-full px-3 py-1.5 text-xs font-semibold {{ $demande->status->badgeClasses() }}">{{ $demande->status->label() }}</span>
            </div>
        </div>
    </section>

    <!-- ============================ FORMULAIRE ============================ -->
    <section class="mx-auto max-w-3xl px-4 py-8">
        @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-terracotta-200 bg-terracotta-50 p-4 text-sm text-terracotta-700" role="alert">
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('requests.update', $demande) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- ---------- Statut ---------- -->
            <fieldset class="rounded-2xl border border-ink/10 bg-paper p-5 shadow-soft sm:p-6">
                <legend class="px-1 font-display text-lg font-semibold text-ink">Statut de la demande</legend>
                <div class="mt-3 flex flex-col gap-2.5 sm:flex-row sm:flex-wrap sm:gap-6">
                    @foreach ($statuses as $status)
                        <label class="flex items-center gap-2.5 text-sm text-ink/75">
                            <input type="radio" name="statut" value="{{ $status->value }}" @checked(old('statut', $demande->status->value) === $status->value)
                            class="h-4 w-4 border-ink/25 text-terracotta-500 focus:ring-terracotta-300">
                            {{ $status->label() }}
                        </label>
                    @endforeach
                </div>
                <p class="mt-3 text-xs text-ink/55">Passe-la en «&nbsp;Pourvue&nbsp;» quand tu as trouvé ton objet.</p>
            </fieldset>

            <!-- ---------- Titre + description ---------- -->
            <div class="rounded-2xl border border-ink/10 bg-paper p-5 shadow-soft sm:p-6">
                <div>
                    <label for="titre" class="font-display text-lg font-semibold text-ink">Titre de la demande</label>
                    <input id="titre" name="titre" type="text" required maxlength="255" value="{{ old('titre', $demande->title) }}" class="{{ $champ }}">
                </div>
                <div class="mt-5">
                    <label for="description" class="font-display text-lg font-semibold text-ink">Description</label>
                    <textarea id="description" name="description" rows="5" required maxlength="2000" class="{{ $champ }} resize-y leading-relaxed">{{ old('description', $demande->description) }}</textarea>
                </div>
            </div>

            <!-- ---------- Budget + catégorie ---------- -->
            <div class="grid gap-6 rounded-2xl border border-ink/10 bg-paper p-5 shadow-soft sm:grid-cols-2 sm:p-6">
                <div>
                    <label for="budget" class="font-display text-lg font-semibold text-ink">Budget maximum</label>
                    <div class="mt-3 flex items-stretch">
                        <input id="budget" name="budget" type="number" inputmode="numeric" min="0" step="1" required value="{{ old('budget', (float) $demande->budget) }}"
                               class="w-full rounded-l-xl border border-ink/15 bg-cream px-4 py-3 text-sm text-ink focus:border-terracotta-400 focus:outline-none focus:ring-2 focus:ring-terracotta-200">
                        <span class="grid place-items-center rounded-r-xl border border-l-0 border-ink/15 bg-cream px-4 text-sm font-semibold text-ink/60" aria-hidden="true">€</span>
                    </div>
                </div>
                <div>
                    <label for="categorie" class="font-display text-lg font-semibold text-ink">Catégorie</label>
                    <select id="categorie" name="categorie" required class="{{ $champ }}">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('categorie', $demande->category_id) === $category->id)>{{ $category->title }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- ---------- Date + quartier ---------- -->
            <div class="grid gap-6 rounded-2xl border border-ink/10 bg-paper p-5 shadow-soft sm:grid-cols-2 sm:p-6">
                <div>
                    <label for="date" class="font-display text-lg font-semibold text-ink">Date souhaitée</label>
                    <input id="date" name="date" type="date" required value="{{ old('date', $demande->target_date?->format('Y-m-d')) }}" class="{{ $champ }}">
                </div>
                <div>
                    <label for="quartier" class="font-display text-lg font-semibold text-ink">Quartier de remise</label>
                    <select id="quartier" name="quartier" required class="{{ $champ }}">
                        <option value="">Choisis un quartier…</option>
                        @foreach ($quartiers as $quartier)
                            <option value="{{ $quartier->value }}" @selected(old('quartier', $quartierSlug) === $quartier->value)>{{ $quartier->label() }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- ---------- Actions ---------- -->
            <div class="flex flex-col gap-3 border-t border-ink/10 pt-6 sm:flex-row sm:items-center">
                <button type="submit" class="rounded-xl bg-terracotta-500 px-6 py-3 text-sm font-semibold text-paper shadow-soft transition hover:bg-terracotta-600 sm:flex-1">
                    Mettre à jour
                </button>
                <a href="{{ route('dashboard.buyer') }}" class="rounded-xl border border-ink/15 bg-paper px-6 py-3 text-center text-sm font-semibold text-ink transition hover:border-ink/30 sm:flex-1">Annuler</a>
            </div>
        </form>

        <!-- ---------- Suppression ---------- -->
        @can('delete', $demande)
        <form method="POST" action="{{ route('requests.destroy', $demande) }}"
              onsubmit="return confirm('Supprimer définitivement cette demande ?')"
              class="mt-8 flex flex-col gap-3 rounded-2xl border border-terracotta-200 bg-terracotta-50 p-5 sm:flex-row sm:items-center sm:justify-between">
            @csrf
            @method('DELETE')
            <div>
                <h2 class="font-display text-lg font-bold text-terracotta-800">Supprimer la demande</h2>
                <p class="mt-1 text-sm text-terracotta-700">La demande et ses réponses seront définitivement supprimées.</p>
            </div>
            <button type="submit" class="shrink-0 rounded-xl bg-terracotta-500 px-5 py-3 text-sm font-semibold text-paper shadow-soft transition hover:bg-terracotta-600">
                Supprimer
            </button>
        </form>
        @endcan
    </section>
@endsection
