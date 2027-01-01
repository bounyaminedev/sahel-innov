<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RejectProjetRequest;
use App\Models\Projet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ValidationProjetController extends Controller
{
    /**
     * Afficher la liste paginée des projets au statut soumis.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Projet::class);

        $projets = Projet::query()
            ->where('statut', Projet::STATUT_SOUMIS)
            ->with(['porteur', 'domaine'])
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.projets.index', compact('projets'));
    }

    /**
     * Valider un projet au statut soumis (RG03).
     */
    public function valider(Projet $projet): RedirectResponse
    {
        Gate::authorize('examiner', $projet);

        $projet->update([
            'statut' => Projet::STATUT_VALIDE,
        ]);

        return redirect()
            ->route('admin.projets.index')
            ->with('status', 'Projet validé.');
    }

    /**
     * Rejeter un projet au statut soumis avec un motif obligatoire (RG05).
     */
    public function rejeter(RejectProjetRequest $request, Projet $projet): RedirectResponse
    {
        Gate::authorize('examiner', $projet);

        $projet->update([
            'statut' => Projet::STATUT_REJETE,
            'motif_rejet' => trim((string) $request->validated('motif_rejet')),
        ]);

        return redirect()
            ->route('admin.projets.index')
            ->with('status', 'Projet rejeté.');
    }
}
