@extends('layouts.app')

@section('title', 'Inscription — Sahel Innov')

@section('content')
    <div class="mx-auto w-full max-w-md">
        <div class="mb-6 text-center">
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-amber-700">
                Espace porteur
            </p>
            <h1 class="mt-1 text-2xl font-semibold tracking-tight text-slate-900">Créer un compte</h1>
            <p class="mt-2 text-sm text-slate-600">
                Inscrivez-vous pour déposer et suivre vos projets d'incubation.
            </p>
        </div>

        <x-card padding="p-6 sm:p-8">
            <form method="POST" action="{{ route('inscription.store') }}" class="space-y-5" novalidate>
                @csrf

                <x-field
                    name="name"
                    label="Nom"
                    type="text"
                    :required="true"
                    maxlength="150"
                    autocomplete="name"
                />

                <x-field
                    name="email"
                    label="Adresse e-mail"
                    type="email"
                    :required="true"
                    maxlength="255"
                    autocomplete="email"
                />

                <x-field
                    name="password"
                    label="Mot de passe"
                    type="password"
                    :required="true"
                    minlength="8"
                    autocomplete="new-password"
                    hint="Au moins 8 caractères."
                />

                <x-field
                    name="password_confirmation"
                    label="Confirmer le mot de passe"
                    type="password"
                    :required="true"
                    minlength="8"
                    autocomplete="new-password"
                />

                <x-button type="submit" variant="primary" size="lg" class="w-full">
                    Créer mon compte
                </x-button>
            </form>
        </x-card>

        <p class="mt-6 text-center text-sm text-slate-600">
            Vous avez déjà un compte ?
            <a
                href="{{ route('connexion.create') }}"
                class="font-semibold text-emerald-800 underline decoration-amber-500 decoration-2 underline-offset-4 hover:text-emerald-900"
            >
                Se connecter
            </a>
        </p>
    </div>
@endsection
