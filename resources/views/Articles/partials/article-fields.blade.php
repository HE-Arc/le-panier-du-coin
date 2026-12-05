<!-- ---------- Photos ---------- -->
<fieldset class="rounded-2xl border border-ink/10 bg-paper p-5 shadow-soft sm:p-6">
    <legend class="px-1 font-display text-lg font-semibold text-ink">Photos de l'objet</legend>

    <div id="photos-dropzone" class="mt-3 rounded-2xl border-2 border-dashed border-ink/20 bg-cream px-5 py-8 text-center">
        <span class="mx-auto grid h-11 w-11 place-items-center rounded-xl bg-terracotta-100 text-terracotta-600" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5"><path d="M12 16V5m0 0L8 9m4-4 4 4"/><path d="M4 17v1.5A2.5 2.5 0 0 0 6.5 21h11a2.5 2.5 0 0 0 2.5-2.5V17"/></svg>
        </span>
        <p class="mt-3 text-sm font-semibold text-ink">Glisse tes photos ici ou clique pour choisir</p>
        <p class="mt-1 text-xs text-ink/55">JPG ou PNG, 5 Mo maximum par photo · 4 photos au total</p>
        <label for="photos" class="mt-4 inline-block cursor-pointer rounded-xl border border-ink/15 bg-paper px-4 py-2 text-sm font-semibold text-ink transition hover:border-terracotta-300 hover:text-terracotta-600">
            Choisir des photos
        </label>
        <input id="photos" name="photos[]" type="file" accept="image/jpeg,image/png" multiple class="sr-only">
        @error('photos') <p class="mt-2 text-xs text-red-600">{{ $message }}</p> @enderror
        @error('photos.*') <p class="mt-2 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div id="photos-preview" class="mt-4 grid grid-cols-4 gap-3" aria-live="polite"@if ($article) data-existing="{{ json_encode($existingPictures) }}"@endif></div>
    @if ($article)
        <input type="hidden" name="cover" id="photos-cover">
        <div id="photos-removed"></div>
    @endif
    <p id="photos-error" class="mt-2 text-xs text-red-600" role="alert"></p>
    <p class="mt-3 text-xs text-ink/55">
        <span id="photos-count">0 / 4 photos</span> · Clique sur une photo pour la mettre en couverture.
    </p>
</fieldset>

<!-- ---------- Titre + description ---------- -->
<x-ui.card>
    <x-ui.field for="titre" label="Titre de l'annonce">
        <x-ui.input id="titre" name="titre" type="text" required maxlength="80" value="{{ old('titre', $article?->title ?? 'Vélo de ville — 3 vitesses') }}"
                    placeholder="Ex. Vélo de ville — 3 vitesses" class="mt-3" />
    </x-ui.field>

    <x-ui.field for="description" label="Description" class="mt-5" hint="Plus la description est précise, plus les acheteurs te contactent en confiance.">
        <x-ui.textarea id="description" name="description" required rows="6"
                       placeholder="Décris l'état, la marque, ce qui est fourni…" class="mt-3">{{ old('description', $article?->description) }}</x-ui.textarea>
    </x-ui.field>

    <x-ui.field for="brand" label="Marque" class="mt-5">
        <x-ui.input id="brand" name="brand" type="text" required maxlength="255" value="{{ old('brand', $article?->brand) }}"
                    placeholder="Ex. Peugeot, Decathlon, Artisanal…" class="mt-3" />
    </x-ui.field>
</x-ui.card>

<!-- ---------- Prix ---------- -->
<x-ui.card>
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="min-w-0 flex-1 sm:min-w-[10rem]">
            <x-ui.field for="prix" label="Prix">
                <div class="mt-3 flex min-w-0 items-stretch">
                    <x-ui.input id="prix" name="prix" type="number" inputmode="numeric" min="0" step="1" :required="$article !== null" value="{{ old('prix', $article ? (float) $article->price : 45) }}"
                                placeholder="0" rounded="l" />
                    <span class="grid place-items-center rounded-r-xl border border-l-0 border-ink/15 bg-cream px-4 text-sm font-semibold text-ink/60" aria-hidden="true">€</span>
                </div>
            </x-ui.field>
        </div>

        <label class="flex items-center gap-2.5 pb-3 text-sm text-ink/75">
            <input type="checkbox" name="negociation" value="1" @checked(old('negociation', $article?->negotiable)) class="h-4 w-4 rounded border-ink/25 text-terracotta-500 focus:ring-terracotta-300">
            Prix à la négociation
        </label>
    </div>
</x-ui.card>

<!-- ---------- Catégorie + état ---------- -->
<x-ui.card>
    <x-ui.field for="categorie" label="Catégorie">
        <x-ui.select id="categorie" name="categorie" required class="mt-3">
            <option value="">Choisis une catégorie…</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('categorie', $article?->category_id) === $category->id)>{{ $category->title }}</option>
            @endforeach
        </x-ui.select>
    </x-ui.field>

    <fieldset class="mt-5">
        <legend class="font-display text-lg font-semibold text-ink">État</legend>
        <div class="mt-3 flex flex-col gap-2.5 sm:flex-row sm:flex-wrap sm:gap-6">
            @foreach ($conditions as $condition)
                <x-ui.check type="radio" name="etat" :value="$condition->value" :checked="old('etat', $article?->condition?->value ?? 'like_new') === $condition->value" :label="$condition->label()" />
            @endforeach
        </div>
    </fieldset>
</x-ui.card>

<!-- ---------- Quartier + disponibilité ---------- -->
<!-- TODO: à adapter selon la BDD -->
<x-ui.card>
    <x-ui.field for="quartier" label="Quartier">
        <x-ui.select id="quartier" name="quartier" :required="$article !== null" class="mt-3">
            @foreach ($quartiers as $quartier)
                <option value="{{ $quartier->value }}" @selected(old('quartier', $quartierSlug) === $quartier->value)>{{ $quartier->label() }}</option>
            @endforeach
        </x-ui.select>
    </x-ui.field>

    <x-ui.field for="disponibilite" label="Disponibilité pour la remise" class="mt-5">
        <x-ui.input id="disponibilite" name="disponibilite" type="text" :maxlength="$article ? 255 : null" value="{{ old('disponibilite', $article?->availability) }}"
                    placeholder="Ex. en semaine après 18 h" class="mt-3" />
    </x-ui.field>
</x-ui.card>

<!-- ---------- Certification ---------- -->
<!-- TODO: à adapter selon si c'est coché ou non-->
<x-ui.card>
    <label class="flex items-start gap-3 text-sm leading-relaxed text-ink/75">
        <input type="checkbox" name="certification" value="1" required @checked(old('certification')) class="mt-0.5 h-4 w-4 shrink-0 rounded border-ink/25 text-terracotta-500 focus:ring-terracotta-300">
        <span>Je certifie que cet objet est autorisé à la vente et que les photos sont les miennes.</span>
    </label>
</x-ui.card>
