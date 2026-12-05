<?php

namespace App\Http\Controllers;

use App\Enums\Quartier;
use App\Enums\RequestStatus;
use App\Http\Requests\StoreDemandeRequest;
use App\Models\Answer;
use App\Models\Category;
use App\Models\ItemRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class RequestsController extends Controller
{
    private const PAR_PAGE = 6;

    // Liste des demandes, filtrée selon les paramètres de l'URL
    public function index(Request $request): View {
        // Par défaut, seules les demandes ouvertes sont affichées
        $filters = $request->all() + ['statut' => [RequestStatus::Open->value]];

        // "Charger plus" augmente le nombre de demandes affichées (plafonné)
        $nombre = min(max((int) $request->input('nombre', self::PAR_PAGE), self::PAR_PAGE), 120);

        $demandes = ItemRequest::forListing($filters)->paginate($nombre)->withQueryString();

        return view('Articles.request_list', [
            'demandes' => $demandes,
            'statutsActifs' => (array) $filters['statut'],
            'nombreSuivant' => $nombre + self::PAR_PAGE,
            ...ItemRequest::listingMeta(),
        ]);
    }

    public function create(): View
    {
        return view('Articles.request_adding', [
            'categories' => Category::query()->orderBy('title')->get(),
            'quartiers' => Quartier::cases(),
            'quartierParDefaut' => Quartier::tryFromLabel(auth()->user()?->neighborhood)?->value,
        ]);
    }

    public function store(StoreDemandeRequest $request): RedirectResponse{
        $validated = $request->validated();

        $request->user()->requests()->create([
            'title' => $validated['titre'],
            'description' => $validated['description'],
            'budget' => $validated['budget'],
            'category_id' => $validated['categorie'],
            'target_date' => $validated['date'],
            'location' => Quartier::from($validated['quartier'])->label(),
            'status' => RequestStatus::Open,
            'published_at' => now(),
        ]);

        return redirect()
            ->route('dashboard.buyer')
            ->with('success', 'ItemRequest publiée.');
    }

    // Page "Gérer" : formulaire de modification d'une demande
    public function edit(Request $request, ItemRequest $demande): View
    {
        Gate::authorize('update', $demande);

        return view('Articles.request_edit', [
            'demande' => $demande,
            'categories' => Category::query()->orderBy('title')->get(),
            'statuses' => RequestStatus::cases(),
            'quartiers' => Quartier::cases(),
            'quartierSlug' => Quartier::tryFromLabel($demande->location)?->value,
        ]);
    }

    // Mise à jour d'une demande
    public function update(StoreDemandeRequest $request, ItemRequest $demande): RedirectResponse
    {
        Gate::authorize('update', $demande);
        $validated = $request->validated();

        $demande->update([
            'title' => $validated['titre'],
            'description' => $validated['description'],
            'budget' => $validated['budget'],
            'category_id' => $validated['categorie'],
            'target_date' => $validated['date'],
            'location' => Quartier::from($validated['quartier'])->label(),
            'status' => $validated['statut'],
        ]);

        return redirect()
            ->route('dashboard.buyer')
            ->with('success', 'ItemRequest mise à jour.');
    }

    // Suppression d'une demande
    public function destroy(Request $request, ItemRequest $demande): RedirectResponse
    {
        Gate::authorize('delete', $demande);
        $demande->delete();

        return redirect()
            ->route('dashboard.buyer')
            ->with('success', 'ItemRequest supprimée.');
    }


}
