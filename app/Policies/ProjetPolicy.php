<?php

namespace App\Policies;

use App\Models\Projet;
use App\Models\User;

class ProjetPolicy
{
    public function lister(User $user): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isPorteur();
    }

    public function viewAny(User $user): bool
    {
        return $user->isAdministrateur();
    }

    public function view(User $user, Projet $projet): bool
    {
        return $user->isAdministrateur()
            || $projet->porteur_id === $user->id
            || $projet->mentor_id === $user->id;
    }

    public function update(User $user, Projet $projet): bool
    {
        return $user->isPorteur()
            && $projet->porteur_id === $user->id
            && in_array($projet->statut, [Projet::STATUT_BROUILLON, Projet::STATUT_REJETE], true);
    }

    public function soumettre(User $user, Projet $projet): bool
    {
        return $this->update($user, $projet);
    }

    public function examiner(User $user, Projet $projet): bool
    {
        return $user->isAdministrateur()
            && $projet->statut === Projet::STATUT_SOUMIS;
    }
}
