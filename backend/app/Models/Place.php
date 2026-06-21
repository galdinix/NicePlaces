<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Place extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
        'latitude',
        'longitude',
        'location', // PostGIS geography point
        'place_type',
    ];

    /**
     * Relacionamento: Um local possui várias imagens (polimórfico).
     */
    public function images(): MorphMany
    {
        return $this->morphMany(Image::class, 'imageable');
    }

    /**
     * Relacionamento: Um local possui várias avaliações.
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Scope: calcula a média de rating das avaliações aprovadas.
     * Retorna null se não houver avaliações aprovadas.
     */
    public function scopeAvgRating(Builder $query): Builder
    {
        return $query->withAvg(
            ['reviews' => fn (Builder $q) => $q->where('status', 'approved')],
            'rating'
        );
    }
}
