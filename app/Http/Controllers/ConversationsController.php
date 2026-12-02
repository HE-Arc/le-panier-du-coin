<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Conversation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Request as Demande;

class ConversationsController extends Controller
{
    // Affiche une discussion et marque les messages reçus comme lus
    public function show(Request $request, Conversation $conversation): View
    {
        $user = $request->user();
        $this->authorizeParticipant($request, $conversation);

        $conversation->markAsReadFor($user);
        $conversation->load(['article.seller', 'request', 'participants', 'messages' => fn ($q) => $q->oldest()]);

        return view('Management.conversation', [
            'conversation' => $conversation,
            'article' => $conversation->article,
            'interlocutor' => $conversation->otherParticipant($user),
            'demande' => $conversation->request,
            // Vendeur = propriétaire de l'annonce, ou personne qui a répondu à la demande d'un autre
            'isSeller' => $conversation->article?->seller_id === $user->id
                || ($conversation->request && $conversation->request->requester_id !== $user->id),
        ]);
    }

    // Envoi d'une réponse dans la discussion
    public function reply(Request $request, Conversation $conversation): RedirectResponse
    {
        $this->authorizeParticipant($request, $conversation);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $conversation->reply($request->user(), $validated['body']);

        return redirect()->to(route('conversations.show', $conversation) . '#dernier-message');
    }

    // Bouton "Contacter le vendeur" : ouvre (ou crée) la discussion avec le vendeur de l'annonce
    public function contact(Request $request, Article $article): RedirectResponse
    {
        abort_if($request->user()->id === $article->seller_id, 403);
        abort_unless($article->isContactable(), 404);

        return redirect()->route('conversations.show', $article->openConversationWith($request->user()));
    }

    // Seuls les participants peuvent lire et écrire dans la discussion
    private function authorizeParticipant(Request $request, Conversation $conversation): void
    {
        abort_unless($conversation->hasParticipant($request->user()), 403);
    }

    // Bouton "Prendre contact" sur une demande : ouvre discussion avec le demandeur
    public function contactRequest(Request $request, Demande $demande): RedirectResponse
    {
        abort_if($request->user()->id === $demande->requester_id, 403);
        abort_unless($demande->isContactable(), 404);

        return redirect()->route(
            'conversations.show',
            $demande->openConversationWith($request->user())
        );
    }
}
