<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreJalonRequest;
use App\Http\Requests\UpdateJalonRequest;
use App\Models\Jalon;
use App\Models\Projet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class JalonController extends Controller
{
    /**
     * Ajouter un jalon non terminé à un projet validé du porteur (F06).
     */
    public function store(StoreJalonRequest $request, Projet $projet): RedirectResponse
    {
        Gate::authorize('gererJalons', $projet);

        $donnees = $request->validated();

        $projet->jalons()->create([
            'titre' => trim((string) $donnees['titre']),
            'echeance' => $donnees['echeance'] ?? null,
            'termine' => false,
        ]);

        return redirect()
            ->route('projets.suivi', $projet)
            ->with('status', 'Jalon ajouté.');
    }

    /**
     * Modifier le titre et l'échéance d'un jalon (F06).
     */
    public function update(UpdateJalonRequest $request, Projet $projet, Jalon $jalon): RedirectResponse
    {
        Gate::authorize('gererJalons', $projet);

        $donnees = $request->validated();
        $donnees['titre'] = trim((string) $donnees['titre']);

        $jalon->update($donnees);

        return redirect()
            ->route('projets.suivi', $projet)
            ->with('status', 'Jalon modifié.');
    }

    /**
     * Basculer un jalon entre terminé et non terminé (F06, RG10).
     */
    public function terminer(Projet $projet, Jalon $jalon): RedirectResponse
    {
        Gate::authorize('gererJalons', $projet);

        $jalon->update([
            'termine' => ! $jalon->termine,
        ]);

        return redirect()
            ->route('projets.suivi', $projet)
            ->with(
                'status',
                $jalon->termine
                    ? 'Jalon marqué comme terminé.'
                    : 'Jalon marqué comme non terminé.',
            );
    }
}
