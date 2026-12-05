@extends("layout.app")
@section('title', "Gérer la demande")
@section("content")
    @php
        $itemRequest = $demande;
    @endphp

        <!-- ============================ TÊTE DE FORMULAIRE ============================ -->
    <section class="border-b border-ink/10 bg-paper">
        <div class="mx-auto max-w-3xl px-4 py-8 sm:py-10">
            <x-ui.breadcrumb size="xs" :items="[
                ['label' => 'Accueil', 'url' => route('home')],
                ['label' => 'Mes demandes', 'url' => route('dashboard.buyer')],
                ['label' => 'Gérer la demande'],
            ]" />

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
                        <x-ui.check
                            type="radio"
                            name="statut"
                            :value="$status->value"
                            :checked="old('statut', $demande->status->value) === $status->value"
                            :label="$status->label()"
                        />
                    @endforeach
                </div>
                <p class="mt-3 text-xs text-ink/55">Passe-la en «&nbsp;Pourvue&nbsp;» quand tu as trouvé ton objet.</p>
            </fieldset>

            @include('Articles.partials.request-fields', [
                'itemRequest' => $itemRequest,
                'categories' => $categories,
                'quartiers' => $quartiers,
                'quartierValue' => $quartierSlug,
                'labelSize' => 'lg',
                'showHelp' => false,
                'minDate' => null,
                'budgetPlaceholder' => null,
            ])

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
