<?php

namespace App\Http\Controllers;

use App\Enums\ArticleCondition;
use App\Enums\Quartier;
use App\Models\Category;
use App\Models\ArticlePicture;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\SearchArticleRequest;
use App\Http\Requests\StoreArticleRequest;
use App\Models\Article;

class ArticlesController extends Controller
{
    // Slug du formulaire => libellé stocké dans articles.location
    // Méthode pour afficher tous les articles de la BDD
    public function index(): View{
        $articles = Article::forResearch([], 'pertinence')->paginate(9);

        $meta = Article::researchMeta();

        return view('research', [
            'articles' => $articles,
            'categories' => $meta['categories'],
            'locations' => $meta['locations'],
            'conditions' => $meta['conditions'],
            'priceRanges' => $meta['priceRanges'],
        ]);
    }

    public function search(SearchArticleRequest $request): View{
        $validated = $request->validated();
        $tri = $validated['tri'] ?? 'pertinence';

        $articles = Article::forResearch($validated, $tri)
            ->paginate(9)
            ->withQueryString();

        $meta = Article::researchMeta();

        return view('research', [
            'articles' => $articles,
            'categories' => $meta['categories'],
            'locations' => $meta['locations'],
            'conditions' => $meta['conditions'],
            'priceRanges' => $meta['priceRanges'],
        ]);
    }

    public function details(Request $request, Article $article): View{

        // Le propriétaire ne gonfle pas son propre compteur de vues.
        // Une même session ne compte qu'une seule vue par annonce (anti-reload).
        if ($request->user()?->id !== $article->seller_id && !session()->has('viewed_article_'.$article->id)) {
            $article->increment('views');
            $article->articleViews()->create();
            session()->put('viewed_article_'.$article->id, true);
        }

        $article->load(['category', 'seller', 'pictures', 'primaryPicture']);

        return view('Articles.article_details', compact('article'));
    }

    public function create(): View{
        $categories = Category::query()->orderBy('title')->get();
        $conditions = ArticleCondition::cases();
        $quartiers = Quartier::cases();

        return view('Articles.article_adding', compact('categories', 'conditions', 'quartiers'));
    }

    //Ajout d'une annonce
    public function store(StoreArticleRequest $request): RedirectResponse{
        $validated = $request->validated();

       $article = Article::create([
            'title'        => $validated['titre'],
            'description'  => $validated['description'],
            'price'        => $validated['prix'],
            'brand'        => $validated['brand'],
            'negotiable'   => $request->boolean('negociation'),
            'category_id'  => $validated['categorie'],
            'condition'    => $validated['etat'],
            'location'     => Quartier::from($validated['quartier'])->label(),
            'availability' => $validated['disponibilite'] ?? '',
            'seller_id'    => $request->user()->id,
            'status'       => 'available',
            'views'        => 0,
            'published_at' => now(),
        ]);

        foreach($request->file('photos', []) as $index => $photo){
            $path = $photo->store('articles/'.$article->id,'public');

            $article->pictures()->create([
                'image_path' => $path,
                'is_primary' => $index === 0,
            ]);
        }

        return redirect()
            ->route('dashboard.seller')
            ->with('success', 'Annonce créée avec succès.');
    }
    //pour récupérer les infos d'un article dans la page d'édition
    public function edit(Request $request, Article $article): View{
        Gate::authorize('update', $article);

        $categories = Category::query()->orderBy('title')->get();

        $conditions = ArticleCondition::cases();

        $quartiers = Quartier::cases();

        $quartierSlug = Quartier::tryFromLabel($article->location)?->value;

        $existingPictures = $article->pictures()
                            ->orderByDesc('is_primary')
                            ->oldest()
                            ->get()
                            ->map(fn ($picture) => [
                                'id' => $picture->id,
                                'url' => asset('storage/'.$picture->image_path),
                            ]);

        return view('Articles.article_edit', compact('article', 'categories', 'conditions', 'quartiers', 'quartierSlug', 'existingPictures'));

    }

    // mettre à jour un article dans la BDD
    public function update(StoreArticleRequest $request, Article $article): RedirectResponse{
        Gate::authorize('update', $article);
        $validated = $request->validated();

        $removeIds = $validated['remove_photos'] ?? [];
        $newFiles = $request->file('photos', []);

        // 0. Pas plus de 4 photos au total (celles qu'on garde + les nouvelles)
        $kept = $article->pictures()->whereNotIn('id', $removeIds)->count();
        if ($kept + count($newFiles) > 4) {
            return back()
                ->withErrors(['photos' => 'Une annonce peut avoir 4 photos au maximum.'])
                ->withInput();
        }

        $article->update([
            'title' => $validated['titre'],
            'description' => $validated['description'],
            'price' => $validated['prix'],
            'brand' => $validated['brand'],
            'negotiable' => $request->boolean('negociation'),
            'category_id' => $validated['categorie'],
            'condition' => $validated['etat'],
            'location' => Quartier::from($validated['quartier'])->label(),
            'availability' => $validated['disponibilite'] ?? '',
        ]);

        // 1. Supprimer les photos retirées (fichier + ligne en BDD)
        //    On passe par $article->pictures() : impossible de supprimer la photo d'une autre annonce
        $article->pictures()->whereIn('id', $removeIds)->get()
            ->each(function (ArticlePicture $picture) {
                Storage::disk('public')->delete($picture->image_path);
                $picture->delete();
            });

        // 2. Enregistrer les nouvelles photos
        $newPictures = [];
        foreach ($newFiles as $photo) {
            $newPictures[] = $article->pictures()->create([
                'image_path' => $photo->store('articles/'.$article->id, 'public'),
                'is_primary' => false,
            ]);
        }

        // 3. Couverture : "new-2" => 3e nouvelle photo, sinon id d'une photo existante
        $cover = $validated['cover'] ?? null;
        $coverPicture = null;
        if ($cover && str_starts_with($cover, 'new-')) {
            $coverPicture = $newPictures[(int) substr($cover, 4)] ?? null;
        } elseif ($cover) {
            $coverPicture = $article->pictures()->find($cover);
        }
        // Sécurité : si rien de valide, la plus ancienne photo restante
        $coverPicture ??= $article->pictures()->oldest()->first();

        // Requêtes directes en BDD : $coverPicture->update() ne ferait rien si le modèle
        // a été chargé avec is_primary = true (Eloquent ne verrait aucun changement).
        $article->pictures()->update(['is_primary' => false]);
        if ($coverPicture) {
            $article->pictures()->whereKey($coverPicture->id)->update(['is_primary' => true]);
        }

        return redirect()
            ->route('dashboard.seller')
            ->with('success', 'Annonce mise à jour.');
    }

    // supprimer un article de la BDD
    public function destroy(Request $request, Article $article): RedirectResponse{
        Gate::authorize('delete', $article);

        //delete dans storage/app/public/articles... des images
        \Illuminate\Support\Facades\Storage::disk('public')->deleteDirectory('articles/' . $article->id);

        $article->delete();

        return redirect()
            ->route('dashboard.seller')
            ->with('success', 'Annonce supprimée.');
    }

}

