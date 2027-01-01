<?php

namespace App\Models;

use Database\Factories\CommentaireFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['jalon_id', 'auteur_id', 'contenu'])]
class Commentaire extends Model
{
    /** @use HasFactory<CommentaireFactory> */
    use HasFactory;

    public function jalon(): BelongsTo
    {
        return $this->belongsTo(Jalon::class);
    }

    public function auteur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'auteur_id');
    }
}
