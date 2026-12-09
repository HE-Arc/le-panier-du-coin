<?php

namespace App\Models;

use App\Enums\ArticleStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'article_id',
    'request_id',
])]
class Conversation extends Model
{
    use HasFactory, HasUuids;

    public function messages(): HasMany{
        return $this->hasMany(Message::class);
    }

    // Récupération de l'article dont on discute
    public function article(): BelongsTo{
        return $this->belongsTo(Article::class);
    }

    // Récupération de la demande à l'origine de la discussion (si elle part d'une réponse)
    public function request(): BelongsTo{
        return $this->belongsTo(ItemRequest::class);
    }

    // Récupération des participants à la conversation
    public function participants(): BelongsToMany{
        return $this->belongsToMany(User::class, 'conversation_participants');
    }

    // Récupération du dernier message de la conversation
    public function latestMessage(): HasOne{
        return $this->hasOne(Message::class)->latestOfMany();
    }


    public function scopePurchasesOf(Builder $query, User $user): Builder{
        return $query
            ->whereNull('request_id')
            ->whereHas('participants', fn ($q) => $q->whereKey($user->id))
            ->whereHas('article', fn ($q) => $q
                ->where('seller_id', '!=', $user->id)
                ->where('status', '!=', ArticleStatus::Sold->value))
            ->has('messages')
            ->with(['article.seller', 'latestMessage'])
            ->withUnreadCountFor($user)
            ->latest('updated_at');
    }

    public function scopeWithUnreadCountFor(Builder $query, User $user): Builder{
        return $query->withCount(['messages as unread_count' => fn ($q) => $q
            ->where('sender_id', '!=', $user->id)
            ->whereNull('read_at')]);
    }

    // Statut de l'achat du point de vue de l'acheteur : libellé + classes du badge
    public function purchaseStatusFor(User $user): array{
        if ($this->article->status === ArticleStatus::Reserved) {
            return ['label' => 'Remise prévue', 'classes' => 'bg-sage-100 text-sage-700'];
        }

        if ($this->latestMessage?->sender_id === $user->id) {
            return ['label' => 'En attente de réponse', 'classes' => 'bg-ink/10 text-ink/60'];
        }

        return ['label' => 'En discussion', 'classes' => 'bg-amber-100 text-amber-700'];
    }

    public function scopeSalesOf(Builder $query, User $user): Builder{
        return $query
            ->where(fn ($q) => $q
                ->whereHas('article', fn ($a) => $a->where('seller_id', $user->id))
                ->orWhere(fn ($r) => $r
                    ->whereHas('participants', fn ($p) => $p->whereKey($user->id))
                    ->whereHas('request', fn ($d) => $d->where('requester_id', '!=', $user->id))))
            ->has('messages')
            ->with(['article', 'request', 'participants', 'latestMessage'])
            ->withUnreadCountFor($user)
            ->latest('updated_at');
    }

    // L'autre personne de la conversation (l'interlocuteur)
    public function otherParticipant(User $user): ?User{
        return $this->participants->firstWhere('id', '!=', $user->id);
    }

    // L'utilisateur participe-t-il à la conversation ?
    public function hasParticipant(User $user): bool{
        return $this->participants()->whereKey($user->id)->exists();
    }

    // Marque comme lus les messages reçus par l'utilisateur
    public function markAsReadFor(User $user): void{
        $this->messages()
            ->where('sender_id', '!=', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }

    // Ajoute un message envoyé par l'utilisateur et remonte la conversation en tête de liste
    public function reply(User $user, string $body): Message{
        $message = $this->messages()->create([
            'sender_id' => $user->id,
            'body' => $body,
        ]);

        $this->touch();

        return $message;
    }
}
