<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchArticlesTest extends TestCase
{
    use RefreshDatabase;

    public function test_filter_by_categorie_only_shows_matching_articles(): void
    {
        $seller = User::factory()->create();
        $categoryA = Category::create(['title' => 'Catégorie AlphaUnique']);
        $categoryB = Category::create(['title' => 'Catégorie BetaUnique']);

        $this->makeArticle($seller, [
            'title' => 'AlphaCategorieUnique',
            'category' => $categoryA,
        ]);
        $this->makeArticle($seller, [
            'title' => 'BetaCategorieUnique',
            'category' => $categoryB,
        ]);

        $this->get(route('search', ['categorie' => [$categoryA->id]]))
            ->assertOk()
            ->assertSee('AlphaCategorieUnique')
            ->assertDontSee('BetaCategorieUnique');
    }

    public function test_filter_by_price_range(): void
    {
        $seller = User::factory()->create();

        $this->makeArticle($seller, ['title' => 'PrixDixUnique', 'price' => 10]);
        $this->makeArticle($seller, ['title' => 'PrixCinquanteUnique', 'price' => 50]);
        $this->makeArticle($seller, ['title' => 'PrixCentUnique', 'price' => 100]);

        $this->get(route('search', ['prix_min' => 20, 'prix_max' => 60]))
            ->assertOk()
            ->assertSee('PrixCinquanteUnique')
            ->assertDontSee('PrixDixUnique')
            ->assertDontSee('PrixCentUnique');
    }

    public function test_prix_max_alone_is_accepted(): void
    {
        $seller = User::factory()->create();

        $this->makeArticle($seller, ['title' => 'PrixDixUnique', 'price' => 10]);
        $this->makeArticle($seller, ['title' => 'PrixCinquanteUnique', 'price' => 50]);
        $this->makeArticle($seller, ['title' => 'PrixCentUnique', 'price' => 100]);

        // Régression : sans prix_min, la règle gte ne doit pas s'appliquer.
        $this->get(route('search', ['prix_max' => 60]))
            ->assertOk()
            ->assertSee('PrixDixUnique')
            ->assertSee('PrixCinquanteUnique')
            ->assertDontSee('PrixCentUnique');
    }

    public function test_filter_by_text(): void
    {
        $seller = User::factory()->create();

        $this->makeArticle($seller, ['title' => 'AlphaCibleUnique']);
        $this->makeArticle($seller, ['title' => 'BetaAutreUnique']);

        $this->get(route('search', ['q' => 'AlphaCibleUnique']))
            ->assertOk()
            ->assertSee('AlphaCibleUnique')
            ->assertDontSee('BetaAutreUnique');
    }

    public function test_filter_by_quartier(): void
    {
        $seller = User::factory()->create();

        $this->makeArticle($seller, [
            'title' => 'CentreVilleUnique',
            'location' => 'Centre-ville',
        ]);
        $this->makeArticle($seller, [
            'title' => 'FaubourgNordUnique',
            'location' => 'Faubourg Nord',
        ]);

        $this->get(route('search', ['quartier' => 'Centre-ville']))
            ->assertOk()
            ->assertSee('CentreVilleUnique')
            ->assertDontSee('FaubourgNordUnique');
    }

    public function test_filter_by_etat(): void
    {
        $seller = User::factory()->create();

        $this->makeArticle($seller, ['title' => 'BonEtatUnique', 'condition' => 'good']);
        $this->makeArticle($seller, ['title' => 'EtatCorrectUnique', 'condition' => 'fair']);

        $this->get(route('search', ['etat' => ['good']]))
            ->assertOk()
            ->assertSee('BonEtatUnique')
            ->assertDontSee('EtatCorrectUnique');
    }

    public function test_tri_prix_sorts_ascending(): void
    {
        $seller = User::factory()->create();

        $this->makeArticle($seller, ['title' => 'ZzzPasCher', 'price' => 10]);
        $this->makeArticle($seller, ['title' => 'AaaCher', 'price' => 30]);

        $this->get(route('search', ['tri' => 'prix']))
            ->assertOk()
            ->assertSeeInOrder(['ZzzPasCher', 'AaaCher']);
    }

    public function test_tri_recent_is_accepted(): void
    {
        $seller = User::factory()->create();

        $this->makeArticle($seller, ['title' => 'RecentUnique']);

        $this->get(route('search', ['tri' => 'recent']))
            ->assertOk()
            ->assertSee('RecentUnique');
    }

    public function test_invalid_filters_redirect_with_errors(): void
    {
        $this->get(route('search', ['prix_min' => -1]))
            ->assertRedirect()
            ->assertSessionHasErrors('prix_min');

        $this->get(route('search', ['prix_min' => 100, 'prix_max' => 50]))
            ->assertRedirect()
            ->assertSessionHasErrors('prix_max');

        $this->get(route('search', ['categorie' => ['not-a-uuid']]))
            ->assertRedirect()
            ->assertSessionHasErrors('categorie.0');
    }

    public function test_unknown_query_param_is_ignored(): void
    {
        $seller = User::factory()->create();

        $this->makeArticle($seller, ['title' => 'AlphaInconnuUnique']);
        $this->makeArticle($seller, ['title' => 'BetaInconnuUnique']);

        $this->get(route('search', ['inconnu' => 1]))
            ->assertOk()
            ->assertSee('AlphaInconnuUnique')
            ->assertSee('BetaInconnuUnique');
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function makeArticle(User $seller, array $overrides = []): Article
    {
        $category = $overrides['category'] ?? Category::create(['title' => 'Catégorie test '.uniqid()]);
        unset($overrides['category']);

        return Article::create(array_merge([
            'title' => 'Annonce test '.uniqid(),
            'description' => 'Description de test suffisamment longue.',
            'location' => 'Centre-ville',
            'price' => 12.5,
            'brand' => 'Marque test',
            'availability' => 'Tous les jours',
            'condition' => 'good',
            'negotiable' => true,
            'seller_id' => $seller->id,
            'category_id' => $category->id,
            'views' => 0,
            'status' => 'available',
            'published_at' => now(),
        ], $overrides));
    }
}
