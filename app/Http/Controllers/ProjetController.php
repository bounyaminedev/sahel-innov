<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjetRequest;
use App\Http\Requests\UpdateProjetRequest;
use App\Models\Domaine;
use App\Models\Projet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ProjetController extends Controller
{
    /**
     * Afficher la liste paginée des projets du porteur connecté.
     */
    public function index(Request $request): View
    {
        Gate::authorize('lister', Projet::class);

        $projets = $request->user()
            ->projets()
            ->with('domaine')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('projets.index', compact('projets'));
    }

    /**
     * Afficher le formulaire de création d'un projet.
     */
    public function create(): View
    {
        Gate::authorize('create', Projet::class);

        $domaines = Domaine::query()->orderBy('nom')->get();

        return view('projets.create', compact('domaines'));
    }

    /**
     * Enregistrer un nouveau projet au statut brouillon (RG03).
     */
    public function store(StoreProjetRequest $request): RedirectResponse
    {
        Gate::authorize('create', Projet::class);

        $donnees = $request->validated();

        $request->user()->projets()->create([
            'domaine_id' => $donnees['domaine_id'],
            'titre' => $donnees['titre'],
            'resume' => $donnees['resume'],
            'equipe' => $donnees['equipe'],
            'statut' => Projet::STATUT_BROUILLON,
            'motif_rejet' => null,
            'mentor_id' => null,
        ]);

        return redirect()
            ->route('projets.index')
            ->with('status', 'Projet créé en brouillon.');
    }

    /**
     * Afficher le détail d'un projet.
     */
    public function show(Projet $projet): View
    {
        Gate::authorize('view', $projet);

        $projet->load('domaine');

        return view('projets.show', compact('projet'));
    }

    /**
     * Afficher le formulaire de modification d'un projet.
     */
    public function edit(Projet $projet): View
    {
        Gate::authorize('update', $projet);

        $domaines = Domaine::query()->orderBy('nom')->get();

        return view('projets.edit', compact('projet', 'domaines'));
    }

    /**
     * Mettre à jour un projet brouillon ou rejeté (RG04).
     */
    public function update(UpdateProjetRequest $request, Projet $projet): RedirectResponse
    {
        Gate::authorize('update', $projet);

        $projet->update($request->validated());

        return redirect()
            ->route('projets.index')
            ->with('status', 'Projet modifié.');
    }

    /**
     * Soumettre un projet brouillon ou rejeté pour validation (RG03, RG06).
     */
    public function soumettre(Request $request, Projet $projet): RedirectResponse
    {
        Gate::authorize('soumettre', $projet);

        $projet->update([
            'statut' => Projet::STATUT_SOUMIS,
            'motif_rejet' => null,
        ]);

        return redirect()
            ->route('projets.index')
            ->with('status', 'Projet soumis pour validation.');
    }
}
