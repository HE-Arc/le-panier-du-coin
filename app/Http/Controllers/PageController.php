<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\ItemRequest;
use App\Models\Review;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(): View
    {

        // récupération des catégorie (comme pour la view annonces)
        $categories = Category::query()
            ->withCount(['articles' => fn ($query) => $query->where('status', 'available')])
            ->orderBy('title')
            ->get()
            ->filter(fn ($category) => $category->articles_count > 0)
            ->values();

        // Récupération du nombre des articles ouverts
        $nbArticles = Article::query()
            ->where('status', 'available')
            ->count();

        // récupération des demandes ouverts (publiées)
        $nbRequests = ItemRequest::query()
            ->where('status', 'open')
            ->whereNotNull('published_at')
            ->count();

        // récupération des 5 derniers articles
        $newArticles = Article::query()
            ->with(['category', 'seller', 'primaryPicture'])
            ->where('status', 'available')
            ->latest('published_at')
            ->take(5)
            ->get();

        // récupération des 3 dernières demandes ouvertes
        $selectionRequests = ItemRequest::query()
            ->with(['category'])
            ->withCount('answers')
            ->where('status', 'open')
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->take(3)
            ->get();

        // Récupération d'un avis récent pour la section réputation
        $testimonial = Review::query()
            ->with(['reviewer', 'reviewee', 'article'])
            ->where('rating', '>=', 4)
            ->latest('created_at')
            ->first();

        $averageRating = (float) Review::query()->avg('rating');
        $nbReviews = Review::query()->count();

        return view('index', compact(
            'categories',
            'nbArticles',
            'selectionRequests',
            'newArticles',
            'nbRequests',
            'testimonial',
            'averageRating',
            'nbReviews',
        ));
    }

    public function condition(): View
    {
        return view('condition');
    }

    public function about(): View
    {
        return view('about');
    }
}
