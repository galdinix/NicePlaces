<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Storage;

class Image extends Model
{
    use HasFactory;

    protected $fillable = [
        'imageable_type',
        'imageable_id',
        'path',
        'url',
    ];

    /**
     * Relacionamento polimórfico: imagem pertence a Place ou Review.
     */
    public function imageable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Accessor: retorna a URL pública da imagem.
     * Usa o campo `url` armazenado, mas recalcula via Storage se necessário.
     */
    public function getUrlAttribute(?string $value): string
    {
        if ($value) {
            return $value;
        }

        return Storage::disk('public')->url($this->path);
    }
}
