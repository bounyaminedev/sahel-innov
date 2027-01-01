<?php

namespace App\Models;

use Database\Factories\DomaineFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nom'])]
class Domaine extends Model
{
    /** @use HasFactory<DomaineFactory> */
    use HasFactory;

    public function projets(): HasMany
    {
        return $this->hasMany(Projet::class);
    }
}
