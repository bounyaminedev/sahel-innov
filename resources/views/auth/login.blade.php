@extends('layouts.app')

@section('title', 'Connexion — Sahel Innov')

@section('content')
    <div class="mx-auto w-full max-w-md">
        <div class="mb-6 text-center">
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-amber-700">
                Espace membre
            </p>
            <h1 class="mt-1 text-2xl font-semibold tracking-tight text-slate-900">Connexion</h1>
            <p class="mt-2 text-sm text-slate-600">
                Accédez à votre espace Sahel Innov.
            </p>
        </div>

        <x-card padding="p-6 sm:p-8">
            <form method="POST" action="{{ route('connexion.store') }}" class="space-y-5" novalidate>
                @csrf

                <x-field
                    name="email"
                    label="Adresse e-mail"
                    type="email"
                    :required="true"
                    autocomplete="email"
                />

                <x-field
                    name="password"
                    label="Mot de passe"
                    type="password"
                    :required="true"
                    autocomplete="current-password"
                />

                <div class="flex items-center gap-2">
                    <input
                        id="remember"
                        name="remember"
                        type="checkbox"
                        value="1"
                        @checked(old('remember'))
                        class="h-4 w-4 rounded border-stone-300 text-emerald-800 focus:ring-emerald-700"
                    >
                    <label for="remember" class="text-sm text-slate-700">Se souvenir de moi</label>
                </div>

                <x-button type="submit" variant="primary" size="lg" class="w-full">
                    Se connecter
                </x-button>
            </form>
        </x-card>

        <p class="mt-6 text-center text-sm text-slate-600">
            Pas encore de compte ?
            <a
                href="{{ route('inscription.create') }}"
                class="font-semibold text-emerald-800 underline decoration-amber-500 decoration-2 underline-offset-4 hover:text-emerald-900"
            >
                Créer un compte
            </a>
        </p>
    </div>
@endsection
