@php
    $itemRequest = $itemRequest ?? null;
    $quartierValue = $quartierValue ?? null;
    $labelSize = $labelSize ?? 'lg';
    $showHelp = $showHelp ?? false;
    $minDate = $minDate ?? null;
    $budgetPlaceholder = $budgetPlaceholder ?? null;

    $inputMargin = $showHelp ? 'mt-2' : 'mt-3';

    $hintTitre = $showHelp ? "Une phrase courte\u{00A0}: l'objet, la taille, l'usage principal." : null;
    $hintDescription = $showHelp ? "Exemple\u{00A0}: «\u{00A0}Poussette double, pliable, pour jumeaux de 8 mois, tissu propre, roues qui roulent bien.\u{00A0}»" : null;
    $hintBudget = $showHelp ? 'Indique le prix le plus haut que tu acceptes.' : null;
    $hintDate = $showHelp ? "Avant laquelle tu as besoin de l'objet." : null;
    $hintQuartier = $showHelp ? "Le quartier dans lequel tu peux récupérer l'objet." : null;
@endphp

<!-- Titre + description -->
<x-ui.card>
    <x-ui.field for="titre" label="Titre de la demande" :hint="$hintTitre" :size="$labelSize">
        <x-ui.input id="titre" name="titre" type="text" required maxlength="255"
            :value="old('titre', $itemRequest?->title)"
            :placeholder="$showHelp ? 'Ex. : poussette double compacte' : null"
            class="{{ $inputMargin }}" />
    </x-ui.field>

    <x-ui.field for="description" label="Description" :hint="$hintDescription" :size="$labelSize" class="mt-5">
        <x-ui.textarea id="description" name="description" rows="5" required maxlength="2000"
            :placeholder="$showHelp ? 'Ce que tu cherches précisément : modèle, dimensions, état acceptable, ce que tu refuses…' : null"
            class="{{ $inputMargin }}">{{ old('description', $itemRequest?->description) }}</x-ui.textarea>
    </x-ui.field>
</x-ui.card>

<!-- Budget + catégorie -->
<x-ui.card>
    @if ($showHelp)
        <p class="text-xs font-bold uppercase tracking-[0.12em] text-ink/50">Ton budget et ta catégorie</p>
    @endif

    <div class="{{ $showHelp ? 'mt-4 ' : '' }}grid gap-5 sm:grid-cols-2">
        <x-ui.field for="budget" label="Budget maximum" :hint="$hintBudget" :size="$labelSize">
            <div class="{{ $inputMargin }} flex min-w-0 items-stretch">
                <x-ui.input id="budget" name="budget" type="number" inputmode="decimal" min="0" step="0.01" required
                    rounded="l"
                    :value="old('budget', $itemRequest ? (float) $itemRequest->budget : null)"
                    :placeholder="$budgetPlaceholder" />
                <span class="grid place-items-center rounded-r-xl border border-l-0 border-ink/15 bg-cream px-4 text-sm font-semibold text-ink/60" aria-hidden="true">CHF</span>
            </div>
        </x-ui.field>

        <x-ui.field for="categorie" label="Catégorie" :size="$labelSize">
            <x-ui.select id="categorie" name="categorie" required class="{{ $inputMargin }}">
                @if ($showHelp)
                    <option value="">Choisir une catégorie</option>
                @endif
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('categorie', $itemRequest?->category_id) === $category->id)>{{ $category->title }}</option>
                @endforeach
            </x-ui.select>
        </x-ui.field>
    </div>
</x-ui.card>

<!-- Date + quartier -->
<x-ui.card>
    @if ($showHelp)
        <p class="text-xs font-bold uppercase tracking-[0.12em] text-ink/50">Quand et où&nbsp;?</p>
    @endif

    <div class="{{ $showHelp ? 'mt-4 ' : '' }}grid gap-5 sm:grid-cols-2">
        <x-ui.field for="date" label="Date souhaitée" :hint="$hintDate" :size="$labelSize">
            <x-ui.input id="date" name="date" type="date" required
                :min="$minDate"
                :value="old('date', $itemRequest?->target_date?->format('Y-m-d'))"
                class="{{ $inputMargin }}" />
        </x-ui.field>

        <x-ui.field for="quartier" label="Quartier de remise" :hint="$hintQuartier" :size="$labelSize">
            <x-ui.select id="quartier" name="quartier" required class="{{ $inputMargin }}">
                <option value="">{{ $showHelp ? 'Choisir un quartier' : 'Choisis un quartier…' }}</option>
                @foreach ($quartiers as $quartier)
                    <option value="{{ $quartier->value }}" @selected(old('quartier', $quartierValue) === $quartier->value)>{{ $quartier->label() }}</option>
                @endforeach
            </x-ui.select>
        </x-ui.field>
    </div>
</x-ui.card>
