<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'telephone', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_PORTEUR = 'porteur';

    public const ROLE_MENTOR = 'mentor';

    public const ROLE_ADMINISTRATEUR = 'administrateur';

    public const ROLES = [
        self::ROLE_PORTEUR,
        self::ROLE_MENTOR,
        self::ROLE_ADMINISTRATEUR,
    ];

    protected $attributes = [
        'role' => self::ROLE_PORTEUR,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function projets(): HasMany
    {
        return $this->hasMany(Projet::class, 'porteur_id');
    }

    public function projetsEncadres(): HasMany
    {
        return $this->hasMany(Projet::class, 'mentor_id');
    }

    public function commentaires(): HasMany
    {
        return $this->hasMany(Commentaire::class, 'auteur_id');
    }

    public function isPorteur(): bool
    {
        return $this->role === self::ROLE_PORTEUR;
    }

    public function isMentor(): bool
    {
        return $this->role === self::ROLE_MENTOR;
    }

    public function isAdministrateur(): bool
    {
        return $this->role === self::ROLE_ADMINISTRATEUR;
    }
}
