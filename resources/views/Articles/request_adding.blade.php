@extends("layout.app")
@section('title', "Déposer une demande")
@section("content")
    <!-- ============================ BANDEAU + FIL D'ARIANE ============================ -->
    <section class="border-b border-ink/10 bg-cream">
        <div class="mx-auto max-w-3xl px-4 py-8 sm:py-10">
            <x-ui.breadcrumb size="sm" :items="[
                ['label' => 'Accueil', 'url' => route('home')],
                ['label' => 'Demandes', 'url' => route('requests.index')],
                ['label' => 'Nouvelle demande'],
            ]" />

            <div class="mt-5 flex items-start gap-3 rounded-2xl border border-sage-200 bg-sage-50 p-4">
                <p class="text-sm leading-relaxed text-sage-800">
                    Déposer une demande, c'est gratuit et ne t'engage à rien.
                </p>
            </div>

            <h1 class="mt-6 font-display text-3xl font-bold tracking-tight text-ink sm:text-4xl">Déposer une demande</h1>
            <p class="mt-3 text-base leading-relaxed text-ink/70">
                Décris l'objet que tu cherches&nbsp;: les habitants qui l'ont déjà pourront te répondre directement.
            </p>
        </div>
    </section>

    <!-- ============================ FORMULAIRE ============================ -->
    <section class="mx-auto max-w-3xl px-4 py-10">
        <form method="POST" action="{{ route('requests.store') }}" class="space-y-6">
            @csrf

            <!-- Encart d'aide -->
            <div class="flex items-start gap-3 rounded-2xl border border-sage-200 bg-sage-50 p-4">
                <p class="text-sm leading-relaxed text-sage-800">
                    Plus ta demande est précise, plus les vendeurs peuvent te répondre utilement.
                </p>
            </div>

            @include('Articles.partials.request-fields', [
                'itemRequest' => null,
                'categories' => $categories,
                'quartiers' => $quartiers,
                'quartierValue' => $quartierParDefaut,
                'labelSize' => 'sm',
                'showHelp' => true,
                'minDate' => now()->toDateString(),
                'budgetPlaceholder' => '80',
            ])

            <!-- Contact -->
            <div class="flex items-start gap-3 rounded-2xl border border-ink/10 bg-paper p-5 shadow-soft sm:p-6">
                <span class="text-sage-600" aria-hidden="true">✉</span>
                <div>
                    <p class="text-sm font-semibold text-ink">Les réponses arrivent dans ton tableau de bord</p>
                    <p class="mt-1 text-xs leading-relaxed text-ink/60">
                        Tes coordonnées restent privées&nbsp;: tu vois les propositions dans «&nbsp;Mes demandes&nbsp;» et tu discutes avec les vendeurs via la messagerie du site.
                    </p>
                </div>
            </div>

            <!-- Actions -->
            <div class="rounded-2xl border border-ink/10 bg-paper p-5 shadow-soft sm:p-6">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <x-ui.button type="submit">Publier la demande</x-ui.button>
                    <x-ui.button variant="secondary" :href="route('requests.index')">Annuler</x-ui.button>
                </div>
                <p class="mt-4 flex items-center gap-2 text-xs text-ink/55">
                    <span class="text-sage-600" aria-hidden="true">✓</span>
                    Tu pourras la modifier ou la supprimer depuis ton tableau de bord.
                </p>
            </div>

        </form>
    </section>
@endsection
