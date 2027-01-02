<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Afficher le formulaire d'inscription.
     */
    public function showInscription(): View
    {
        return view('auth.register');
    }

    /**
     * Créer un compte porteur et connecter l'utilisateur (RG01, RG02).
     */
    public function inscription(RegisterRequest $request): RedirectResponse
    {
        $donnees = $request->validated();

        $utilisateur = User::create([
            'name' => $donnees['name'],
            'email' => $donnees['email'],
            'password' => $donnees['password'],
            'role' => User::ROLE_PORTEUR,
        ]);

        Auth::login($utilisateur);
        $request->session()->regenerate();

        return redirect('/projets');
    }

    /**
     * Afficher le formulaire de connexion.
     */
    public function showConnexion(): View
    {
        return view('auth.login');
    }

    /**
     * Connecter l'utilisateur avec limitation des tentatives.
     */
    public function connexion(LoginRequest $request): RedirectResponse
    {
        $donnees = $request->validated();

        $cleLimite = 'connexion:'.sha1(Str::lower($donnees['email']).'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($cleLimite, 5)) {
            $secondes = RateLimiter::availableIn($cleLimite);

            throw ValidationException::withMessages([
                'email' => __('auth.throttle', ['seconds' => $secondes]),
            ]);
        }

        if (! Auth::attempt([
            'email' => $donnees['email'],
            'password' => $donnees['password'],
        ], $request->boolean('remember'))) {
            RateLimiter::hit($cleLimite, 60);

            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        RateLimiter::clear($cleLimite);
        $request->session()->regenerate();

        $destination = $request->user()->isMentor()
            ? route('mentor.projets.index')
            : '/projets';

        return redirect()->intended($destination);
    }

    /**
     * Déconnecter l'utilisateur et invalider la session.
     */
    public function deconnexion(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/connexion');
    }
}
