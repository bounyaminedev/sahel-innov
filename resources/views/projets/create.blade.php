@extends('layouts.app')

@section('title', 'Créer un projet — Sahel Innov')

@section('content')
    <div class="mx-auto w-full max-w-2xl">
        <div class="mb-6">
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-amber-700">
                Espace porteur
            </p>
            <h1 class="mt-1 text-2xl font-semibold tracking-tight text-slate-900">Créer un projet</h1>
            <p class="mt-2 text-sm text-slate-600">
                Le projet sera enregistré au statut brouillon. Vous pourrez le modifier avant de le soumettre.
            </p>
        </div>

        <x-card padding="p-6 sm:p-8">
            <form method="POST" action="{{ route('projets.store') }}" class="space-y-5" novalidate>
                @csrf

                <x-field
                    name="titre"
                    label="Titre"
                    type="text"
                    :required="true"
                    maxlength="200"
                />

                <x-field
                    name="resume"
                    label="Résumé"
                    type="textarea"
                    :rows="4"
                    :required="true"
                />

                <x-field
                    name="equipe"
                    label="Équipe"
                    type="textarea"
                    :rows="3"
                    :required="true"
                />

                <x-field
                    name="domaine_id"
                    label="Domaine"
                    type="select"
                    :required="true"
                    :options="$domaines->pluck('nom', 'id')"
                    placeholder="Sélectionner un domaine"
                />

                <div class="flex flex-col gap-3 pt-2 sm:flex-row">
                    <x-button type="submit" variant="primary" class="w-full sm:w-auto">
                        Créer le projet
                    </x-button>
                    <x-button :href="route('projets.index')" variant="secondary" class="w-full sm:w-auto">
                        Annuler
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
