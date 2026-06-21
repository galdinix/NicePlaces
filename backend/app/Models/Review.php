<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'place_id',
        'rating',
        'comment',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function place(): BelongsTo
    {
        return $this->belongsTo(Place::class);
    }

    /**
     * Relacionamento: Uma avaliação possui várias imagens (polimórfico).
     */
    public function images(): MorphMany
    {
        return $this->morphMany(Image::class, 'imageable');
    }

    /**
     * Relacionamento: Uma avaliação possui vários comentários.
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * Relacionamento N:N com os critérios de acessibilidade.
     */
    public function criteria(): BelongsToMany
    {
        return $this->belongsToMany(AccessibilityCriterion::class, 'review_criteria', 'review_id', 'criteria_id')
                    ->withPivot('is_present')
                    ->withTimestamps();
    }

    /**
     * Scope: filtra apenas avaliações com status 'approved'.
     */
    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope: filtra avaliações visíveis para o usuário informado.
     *
     * - approved  → visível para todos
     * - pending   → visível apenas para o autor e admins
     * - rejected  → oculta para todos (inclusive o autor)
     */
    public function scopeVisibleFor(Builder $query, ?User $user = null): Builder
    {
        return $query->where(function (Builder $q) use ($user) {
            // Aprovadas são sempre visíveis
            $q->where('status', 'approved');

            if ($user !== null) {
                if ($user->is_admin) {
                    // Admin vê aprovadas e pendentes
                    $q->orWhere('status', 'pending');
                } else {
                    // Autor vê suas próprias pendentes
                    $q->orWhere(function (Builder $inner) use ($user) {
                        $inner->where('status', 'pending')
                              ->where('user_id', $user->id);
                    });
                }
            }
            // rejected nunca aparece
        });
    }
}
