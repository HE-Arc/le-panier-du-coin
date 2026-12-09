@extends("layout.app")
@section('title', "Publier une annonce")
@section("content")
    <!-- ============================ TÊTE DE FORMULAIRE ============================ -->
    <section class="border-b border-ink/10 bg-paper">
        <div class="mx-auto max-w-3xl px-4 py-8 sm:py-10">
            <x-ui.breadcrumb size="xs" :items="[
                ['label' => 'Accueil', 'url' => route('home')],
                ['label' => 'Publier une annonce'],
            ]" />

            <div class="mt-3 flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h1 class="font-display text-3xl font-bold tracking-tight text-ink sm:text-4xl">Publier une annonce</h1>
                    <p class="mt-2 text-sm text-ink/65">Tes coordonnées seront visibles par les acheteurs.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================ FORMULAIRE ============================ -->
    <section class="mx-auto max-w-3xl px-4 py-8">
        <x-form-errors />
        <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
            @include('Articles.partials.article-fields', [
                'article' => null,
                'categories' => $categories,
                'conditions' => $conditions,
                'quartiers' => $quartiers,
                'quartierSlug' => null,
                'existingPictures' => null,
            ])

            <!-- ---------- Actions ---------- -->
            <div class="flex flex-col gap-3 border-t border-ink/10 pt-6 sm:flex-row sm:items-center">
                <!-- TODO: repasser ce bouton en type="submit" quand la route POST existera. -->
                <button type="submit" class="rounded-xl bg-terracotta-500 px-6 py-3 text-sm font-semibold text-paper shadow-soft transition hover:bg-terracotta-600 sm:flex-1">
                    Publier l'annonce
                </button>
                <a href="{{ route('articles.index') }}" class="text-center text-sm font-semibold text-ink/60 hover:text-terracotta-600 sm:px-4">Annuler</a>
            </div>
        </form>
    </section>
<!-- SCRIPTS -->
@push('scripts')
    <script src="{{asset('assets/articles-photos.js')}}"></script>
@endpush
@endsection
