<?php

namespace App\Http\Controllers;

use App\Enums\ArticleStatus;
use App\Models\ArticleView;
use App\Models\User;
use Illuminate\View\View;

class SellerProfileController extends Controller
{
    public function show(User $user): View
    {
        $articles = $user->articles()
            ->where('status', ArticleStatus::Available)
            ->with(['category', 'seller', 'primaryPicture'])
            ->latest('published_at')
            ->get();

        $reviews = $user->reviewsReceived()
            ->with('reviewer')
            ->latest()
            ->get();

        $rating = (float) $reviews->avg('rating');

        $stats = [
            'online'  => $articles->count(),
            'views'   => (int) ArticleView::query()
                ->whereIn('article_id', $user->articles()->select('id'))
                ->count(),
            'reviews' => $reviews->count(),
            'rating'  => $rating > 0 ? round($rating, 1) : null,
        ];

        return view('Management.seller_profil', compact('user', 'articles', 'reviews', 'stats'));
    }
}
