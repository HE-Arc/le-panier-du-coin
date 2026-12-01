<?php

namespace App\Http\Controllers;

use App\Enums\ArticleCondition;
use App\Enums\Quartier;
use App\Models\Category;
use Illuminate\Support\Facades\Gate;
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
        $tri = $request->input('tri','pertinence');

        $articles = Article::forResearch($request->all(), $tri)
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
        if ($request->user()?->id !== $article->seller_id) {
            $article->increment('views');
            $article->articleViews()->create();
        }

        $article->load(['category', 'seller', 'pictures', 'primaryPicture']);

        return view('Articles.article_details', compact('article'));
    }

    public function create(): View{
        $categories = Category::query()->orderBy('title')->get();
        $quartiers = Quartier::cases();

        return view('Articles.article_adding', compact('categories', 'quartiers'));
    }

    //Ajout d'une annonce
    public function store(StoreArticleRequest $request): RedirectResponse{
        $validated = $request->validated();

        Article::create([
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

        $quartierSlug = collect(Quartier::cases())->first(fn ($q) => $q->label() === $article->location)?->value;

        return view('Articles.article_edit', compact('article', 'categories', 'conditions', 'quartiers', 'quartierSlug'));
    }

    // mettre à jour un article dans la BDD
    public function update(StoreArticleRequest $request, Article $article): RedirectResponse{
        Gate::authorize('update', $article);
        $validated = $request->validated();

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

        return redirect()
            ->route('dashboard.seller')
            ->with('success', 'Annonce mise à jour.');
    }

    // supprimer un article de la BDD
    public function destroy(Request $request, Article $article): RedirectResponse{
        Gate::authorize('delete', $article);

        $article->delete();

        return redirect()
            ->route('dashboard.seller')
            ->with('success', 'Annonce supprimée.');
    }

}

