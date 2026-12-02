<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ArticleView;
use App\Models\Conversation;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ManagementController extends Controller
{
    public function dashboardBuyer(Request $request): View{
        $user = $request->user();

        // Achats en cours : conversations directes sur une annonce
        $purchases = Conversation::purchasesOf($user)->get();

        // Demandes + conversations ouvertes par les réponses
        $requests = $user->requests()
            ->withCount([
                'answers',
                'messages as unread_count' => fn ($q) => $q
                    ->where('messages.sender_id', '!=', $user->id)
                    ->whereNull('messages.read_at'),
            ])
            ->with(['conversations' => fn ($q) => $q
                ->with(['latestMessage', 'participants'])
                ->latest('updated_at')])
            ->latest()
            ->get();

        $unreadMessagesCount = $purchases->sum('unread_count')
            + $requests->sum('unread_count');

        return view('Management.dashboard.buyer', compact(
            'user',
            'purchases',
            'requests',
            'unreadMessagesCount'
        ));
    }

    public function dashboardSeller(Request $request): View
    {

        $articles = $request->user()
            ->articles()
            ->with(['conversations' => fn($q) => $q->withCount('messages')])
            ->orderByRaw('(published_at IS NULL)')
            ->orderByDesc('published_at')
            ->get();

        // Annonces actives du vendeur (les autres statuts ne comptent pas)
        $activeArticlesCount = $articles
            ->where('status', \App\Enums\ArticleStatus::Available)
            ->count();

        // Vues du mois courant sur l'ensemble des annonces du vendeur
        $viewCounterMonthly = ArticleView::query()
            ->whereIn('article_id', $articles->modelKeys())
            ->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])
            ->count();

        $averageRating = Review::whereIn('article_id', $articles->modelKeys())
            ->avg('rating');

        $incoming = Conversation::salesOf($request->user())->get();
        $unreadIncomingCount = $incoming->sum('unread_count');


        return view('Management.dashboard.seller', compact('articles', 'activeArticlesCount', 'viewCounterMonthly', 'averageRating', 'incoming', 'unreadIncomingCount'));


        return view('Management.dashboard.seller', compact('articles', 'activeArticlesCount', 'viewCounterMonthly', 'averageRating'));
    }

    public function resetpwd(): View{
        return view('Management.resetpwd');
    }

    public function seller(): View{
        return view('Management.seller_profil');
    }
}
