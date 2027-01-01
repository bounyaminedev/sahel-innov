@extends('layouts.app')

@section('title', 'Inscription — Sahel Innov')

@section('content')
    <div class="mx-auto w-full max-w-md">
        <h1 class="text-2xl font-semibold text-slate-900">Créer un compte</h1>
        <p class="mt-2 text-sm text-slate-600">
            Inscrivez-vous pour déposer et suivre vos projets d'incubation.
        </p>

        <form method="POST" action="{{ route('inscription.store') }}" class="mt-6 space-y-5" novalidate>
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-slate-800">Nom</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name') }}"
                    required
                    maxlength="150"
                    autocomplete="name"
                    class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-base text-slate-900 shadow-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
                >
                @error('name')
                    <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-slate-800">Adresse e-mail</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    maxlength="255"
                    autocomplete="email"
                    class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-base text-slate-900 shadow-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
                >
                @error('email')
                    <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-800">Mot de passe</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    minlength="8"
                    autocomplete="new-password"
                    class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-base text-slate-900 shadow-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
                >
                <p class="mt-1 text-xs text-slate-500">Au moins 8 caractères.</p>
                @error('password')
                    <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-slate-800">Confirmer le mot de passe</label>
                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    required
                    minlength="8"
                    autocomplete="new-password"
                    class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-base text-slate-900 shadow-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
                >
            </div>

            <button
                type="submit"
                class="w-full rounded-md bg-emerald-700 px-4 py-3 text-sm font-semibold text-white transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2"
            >
                Créer mon compte
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-600">
            Vous avez déjà un compte ?
            <a href="{{ route('connexion.create') }}" class="font-medium text-emerald-700 underline underline-offset-4 hover:text-emerald-800">
                Se connecter
            </a>
        </p>
    </div>
@endsection
