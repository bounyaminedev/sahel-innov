<?php

namespace App\Http\Controllers;

use App\Models\Jalon;
use App\Models\Projet;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SuiviProjetController extends Controller
{
    /**
     * Afficher le suivi privé d'un projet validé (RG09, RG10).
     */
    public function show(Projet $projet): View
    {
        Gate::authorize('suivre', $projet);

        $projet->load([
            'domaine',
            'mentor',
            'jalons' => fn ($query) => $query
                ->orderBy('id')
                ->with([
                    'commentaires' => fn ($commentaires) => $commentaires
                        ->orderBy('created_at')
                        ->orderBy('id')
                        ->with('auteur'),
                ]),
        ]);

        $avancement = $projet->avancement();
        $totalJalons = $projet->jalons->count();
        $jalonsTermines = $projet->jalons
            ->filter(fn (Jalon $jalon): bool => (bool) $jalon->termine)
            ->count();

        return view('suivi.show', compact(
            'projet',
            'avancement',
            'totalJalons',
            'jalonsTermines',
        ));
    }
}
