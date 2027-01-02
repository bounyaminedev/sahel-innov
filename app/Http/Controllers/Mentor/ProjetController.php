<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Models\Projet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ProjetController extends Controller
{
    /**
     * Afficher la liste paginée des projets validés attribués au mentor connecté (F07).
     */
    public function index(Request $request): View
    {
        Gate::authorize('listerEncadres', Projet::class);

        $projets = $request->user()
            ->projetsEncadres()
            ->where('statut', Projet::STATUT_VALIDE)
            ->with('domaine')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('mentor.projets.index', compact('projets'));
    }
}
