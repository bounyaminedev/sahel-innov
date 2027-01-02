<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentaireRequest;
use App\Models\Jalon;
use App\Models\Projet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class CommentaireController extends Controller
{
    /**
     * Ajouter un commentaire du mentor attribué sur un jalon du projet (F07, RG09).
     */
    public function store(StoreCommentaireRequest $request, Projet $projet, Jalon $jalon): RedirectResponse
    {
        Gate::authorize('commenter', $projet);

        $jalon->commentaires()->create([
            'auteur_id' => $request->user()->id,
            'contenu' => trim((string) $request->validated('contenu')),
        ]);

        return redirect()
            ->to(route('projets.suivi', $projet).'#jalon-'.$jalon->id)
            ->with('status', 'Commentaire ajouté.');
    }
}
