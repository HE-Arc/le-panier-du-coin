@extends("layout.app")
@section('title', "Modifier l'annonce")
@section("content")
    <!-- ============================ TÊTE DE FORMULAIRE ============================ -->
    <section class="border-b border-ink/10 bg-paper">
        <div class="mx-auto max-w-3xl px-4 py-8 sm:py-10">
            <x-ui.breadcrumb size="xs" :items="[
                ['label' => 'Accueil', 'url' => route('home')],
                ['label' => 'Mes annonces', 'url' => route('dashboard.seller')],
                ['label' => 'Modifier l\'annonce'],
            ]" />

            <div class="mt-3 flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h1 class="font-display text-3xl font-bold tracking-tight text-ink sm:text-4xl">Modifier l'annonce</h1>
                    <p class="mt-2 text-sm text-ink/65">Mets à jour les informations de «&nbsp;{{ $article->title }}&nbsp;».</p>
                </div>
                <p class="flex items-center gap-1.5 rounded-full border border-ink/15 bg-cream px-3 py-1.5 text-xs font-semibold text-ink/70" role="status">
                    <span class="h-1.5 w-1.5 rounded-full bg-ink/40" aria-hidden="true"{{ $statusBadges[$article->status->value] ?? '' }}></span>
                    {{ $article->status->label() }}
                </p>
            </div>
        </div>
    </section>

    <!-- ============================ FORMULAIRE ============================ -->
    <section class="mx-auto max-w-3xl px-4 py-8">
        <form method="POST" action="{{ route('articles.update', $article) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            @include('Articles.partials.article-fields', [
                'article' => $article,
                'categories' => $categories,
                'conditions' => $conditions,
                'quartiers' => $quartiers,
                'quartierSlug' => $quartierSlug,
                'existingPictures' => $existingPictures,
            ])

            <!-- ---------- Actions ---------- -->
            <div class="flex flex-col gap-3 border-t border-ink/10 pt-6 sm:flex-row sm:items-center">
                <button type="submit" class="rounded-xl bg-terracotta-500 px-6 py-3 text-sm font-semibold text-paper shadow-soft transition hover:bg-terracotta-600 sm:flex-1">
                    Mettre à jour
                </button>
                <a href="{{ route('dashboard.seller') }}" class="rounded-xl border border-ink/15 bg-paper px-6 py-3 text-center text-sm font-semibold text-ink transition hover:border-ink/30 sm:flex-1">Annuler</a>
            </div>
        </form>
    </section>
<!-- SCRIPTS -->
@push('scripts')
    <script src="{{asset('assets/articles-photos.js')}}"></script>
@endpush
@endsection
