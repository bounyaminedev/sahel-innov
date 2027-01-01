<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateRoleRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CompteController extends Controller
{
    /**
     * Afficher la liste paginée des comptes.
     */
    public function index(): View
    {
        Gate::authorize('viewAny', User::class);

        $comptes = User::query()
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.comptes.index', compact('comptes'));
    }

    /**
     * Mettre à jour le rôle d'un compte (RG02).
     */
    public function updateRole(UpdateRoleRequest $request, User $user): RedirectResponse
    {
        Gate::authorize('updateRole', $user);

        $user->update([
            'role' => $request->validated('role'),
        ]);

        return redirect()
            ->route('admin.comptes.index')
            ->with('status', 'Rôle mis à jour.');
    }
}
