<?php

namespace App\Models;

use Database\Factories\ProjetFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'porteur_id',
    'mentor_id',
    'domaine_id',
    'titre',
    'resume',
    'equipe',
    'statut',
    'motif_rejet',
    'image',
    'document',
])]
class Projet extends Model
{
    /** @use HasFactory<ProjetFactory> */
    use HasFactory;

    public const STATUT_BROUILLON = 'brouillon';

    public const STATUT_SOUMIS = 'soumis';

    public const STATUT_VALIDE = 'valide';

    public const STATUT_REJETE = 'rejete';

    public const STATUTS = [
        self::STATUT_BROUILLON,
        self::STATUT_SOUMIS,
        self::STATUT_VALIDE,
        self::STATUT_REJETE,
    ];

    public const LIBELLES_STATUTS = [
        self::STATUT_BROUILLON => 'Brouillon',
        self::STATUT_SOUMIS => 'Soumis',
        self::STATUT_VALIDE => 'Validé',
        self::STATUT_REJETE => 'Rejeté',
    ];

    protected $attributes = [
        'statut' => self::STATUT_BROUILLON,
    ];

    public function porteur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'porteur_id');
    }

    public function mentor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mentor_id');
    }

    public function domaine(): BelongsTo
    {
        return $this->belongsTo(Domaine::class);
    }

    public function libelleStatut(): string
    {
        return self::LIBELLES_STATUTS[$this->statut] ?? $this->statut;
    }
}
