<?php

// Données de test pour le tableau de bord acheteur :
// - "Mes achats en cours" : conversations + messages entre acheteur et vendeur
// - "Mes demandes" : réponses reçues sur les demandes existantes

namespace Database\Seeders;

use App\Enums\ArticleStatus;
use App\Models\Answer;
use App\Models\Article;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\ItemRequest;
use App\Models\User;
use Illuminate\Database\Seeder;

class ConversationsSeeder extends Seeder
{
    public function run(): void
    {
        $manu = User::where('email', 'manu@test.ch')->firstOrFail();
        $adam = User::where('email', 'adam@example.com')->firstOrFail();

        // L'objet dont la remise est prévue passe en "réservé" (badge "Remise prévue")
        Article::where('title', 'Cache-pots en terre cuite (x3)')
            ->update(['status' => ArticleStatus::Reserved->value]);

        // ---------------------------------------------------------------------------------------------------------
        // Conversations : [titre de l'article, acheteur, messages [expéditeur, texte, il y a X heures, lu ?]]
        // ---------------------------------------------------------------------------------------------------------
        $conversations = [
            // manu achète chez adam
            ['Trottinette pliable adulte', $manu, [
                [$manu, "Bonjour, la trottinette est-elle toujours disponible ?", 30, true],
                [$adam, "Bonjour ! Oui, toujours disponible.", 28, true],
                [$manu, "Super, est-ce qu'elle supporte 90 kg ?", 27, true],
                [$adam, "Oui sans problème, jusqu'à 100 kg. Tu veux passer l'essayer samedi ?", 3, false],
            ]],                                                                        // → En discussion, 1 non lu
            ['Cache-pots en terre cuite (x3)', $manu, [
                [$manu, "Bonjour, je suis intéressé par les trois cache-pots.", 50, true],
                [$adam, "Parfait, ils sont pour toi. Samedi 10 h au Centre-ville ?", 48, true],
                [$manu, "Ça marche, à samedi !", 47, true],
                [$adam, "Je te les réserve. À samedi 10 h devant la boulangerie.", 20, false],
            ]],                                                                        // → Remise prévue, 1 non lu
            ['Machine à café à grains', $manu, [
                [$manu, "Bonjour, la machine fait-elle aussi mousser le lait ?", 22, true],
            ]],                                                                        // → En attente de réponse

            // adam achète chez manu
            ['Vélo de ville — 3 vitesses', $adam, [
                [$adam, "Salut, le vélo est-il adapté pour quelqu'un de 1m80 ?", 10, true],
                [$manu, "Salut ! Oui, le cadre est en taille L, ça devrait aller.", 8, false],
                [$manu, "Tu peux passer l'essayer ce soir après 18 h si tu veux.", 7, false],
            ]],                                                                        // → En discussion, 2 non lus
            ['Lot de 12 romans jeunesse', $adam, [
                [$adam, "Bonjour, accepteriez-vous 20 € pour le lot ?", 5, false],
            ]],                                                                        // → En attente de réponse
        ];

        foreach ($conversations as [$title, $buyer, $messages]) {
            $article = Article::where('title', $title)->firstOrFail();

            // Une seule conversation par article et par acheteur (seeder ré-exécutable)
            $exists = Conversation::where('article_id', $article->id)
                ->whereHas('participants', fn ($q) => $q->whereKey($buyer->id))
                ->exists();

            if ($exists) {
                continue;
            }

            $conversation = Conversation::create(['article_id' => $article->id]);
            $conversation->participants()->attach([$buyer->id, $article->seller_id]);

            foreach ($messages as [$sender, $body, $hoursAgo, $read]) {
                $sentAt = now()->subHours($hoursAgo);

                (new Message)->forceFill([
                    'conversation_id' => $conversation->id,
                    'sender_id' => $sender->id,
                    'body' => $body,
                    'read_at' => $read ? $sentAt->copy()->addMinutes(30) : null,
                    'created_at' => $sentAt,
                    'updated_at' => $sentAt,
                ])->save();
            }

            // La conversation est "mise à jour" au moment du dernier message (tri du tableau de bord)
            $conversation->forceFill(['updated_at' => $sentAt])->saveQuietly();
        }

        // ---------------------------------------------------------------------------------------------------------
        // Réponses aux demandes : [titre de la demande, proposeur, article proposé (ou null), commentaire]
        // ---------------------------------------------------------------------------------------------------------
        $answers = [
            ['Poussette double compacte', $adam, null,
                "J'en ai une dans ma cave, utilisée pour mes neveux. Je peux t'envoyer des photos."],
            ['Set de casseroles antiadhésif', $adam, null,
                "J'ai un set de 6 casseroles presque neuf, je peux te le laisser à 25 €."],
            ['Vélo pliant pour la navette', $adam, 'Trottinette pliable adulte',
                "Pas de vélo pliant, mais ma trottinette pliable pourrait faire l'affaire pour la gare !"],
            ['Étagères murales en métal', $manu, null,
                "J'ai deux étagères en métal noir, 80 cm de large. Ça t'intéresse ?"],
            ['VTT taille adolescent', $manu, 'Vélo de ville — 3 vitesses',
                "Ce n'est pas un VTT, mais mon vélo de ville pourrait convenir à un ado."],
        ];

        foreach ($answers as [$requestTitle, $proposer, $articleTitle, $comment]) {
            $demande = ItemRequest::where('title', $requestTitle)->firstOrFail();
            $article = $articleTitle ? Article::where('title', $articleTitle)->firstOrFail() : null;

            Answer::firstOrCreate(
                ['request_id' => $demande->id, 'proposer_id' => $proposer->id],
                ['proposed_article_id' => $article?->id, 'comment' => $comment]
            );
        }
    }
}
