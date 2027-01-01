@extends('layouts.app')

@section('title', 'Sahel Innov — Incubation des projets étudiants de l’ENSPM')

@section('content')
    <div class="mx-auto max-w-2xl py-8 text-center sm:py-12">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-amber-700">
            ENSPM
        </p>
        <h1 class="mt-2 text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">
            Sahel Innov
        </h1>
        <p class="mx-auto mt-4 max-w-xl text-base text-slate-600">
            La plateforme d’incubation des projets étudiants de l’ENSPM : déposez vos idées,
            suivez leur validation et faites-les grandir.
        </p>

        <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
            <x-button :href="route('inscription.create')" variant="primary">
                Créer un compte
            </x-button>
            <x-button :href="route('connexion.create')" variant="secondary">
                Se connecter
            </x-button>
        </div>
    </div>
@endsection
