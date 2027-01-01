@extends('layouts.app')

@section('title', 'Connexion — Sahel Innov')

@section('content')
    <div class="mx-auto w-full max-w-md">
        <h1 class="text-2xl font-semibold text-slate-900">Connexion</h1>
        <p class="mt-2 text-sm text-slate-600">
            Accédez à votre espace Sahel Innov.
        </p>

        <form method="POST" action="{{ route('connexion.store') }}" class="mt-6 space-y-5" novalidate>
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-slate-800">Adresse e-mail</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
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
                    autocomplete="current-password"
                    class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-base text-slate-900 shadow-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
                >
                @error('password')
                    <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-2">
                <input
                    id="remember"
                    name="remember"
                    type="checkbox"
                    value="1"
                    @checked(old('remember'))
                    class="h-4 w-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-600"
                >
                <label for="remember" class="text-sm text-slate-700">Se souvenir de moi</label>
            </div>

            <button
                type="submit"
                class="w-full rounded-md bg-emerald-700 px-4 py-3 text-sm font-semibold text-white transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2"
            >
                Se connecter
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-600">
            Pas encore de compte ?
            <a href="{{ route('inscription.create') }}" class="font-medium text-emerald-700 underline underline-offset-4 hover:text-emerald-800">
                Créer un compte
            </a>
        </p>
    </div>
@endsection
