<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateMentorRequest;
use App\Models\Projet;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class MentorProjetController extends Controller
{
    /**
     * Afficher la liste paginée des projets validés à attribuer à un mentor.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Projet::class);

        $projets = Projet::query()
            ->where('statut', Projet::STATUT_VALIDE)
            ->with(['domaine', 'porteur', 'mentor'])
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $mentors = User::query()
            ->where('role', User::ROLE_MENTOR)
            ->orderBy('name')
            ->orderBy('id')
            ->get();

        return view('admin.mentors.index', compact('projets', 'mentors'));
    }

    /**
     * Attribuer ou remplacer le mentor d'un projet validé (RG08).
     */
    public function update(UpdateMentorRequest $request, Projet $projet): RedirectResponse
    {
        Gate::authorize('attribuerMentor', $projet);

        $projet->update([
            'mentor_id' => (int) $request->validated('mentor_id'),
        ]);

        return redirect()
            ->route('admin.projets.mentors.index')
            ->with('status', 'Mentor du projet mis à jour.');
    }
}
