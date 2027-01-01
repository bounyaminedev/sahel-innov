@extends('layouts.app')

@section('title', 'Modifier le projet — Sahel Innov')

@section('content')
    <div class="mx-auto w-full max-w-2xl">
        <div class="mb-6">
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-amber-700">
                Espace porteur
            </p>
            <div class="mt-1 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Modifier le projet</h1>
                <x-status-badge
                    :statut="$projet->statut"
                    :libelle="$projet->libelleStatut()"
                />
            </div>
            <p class="mt-2 text-sm text-slate-600">
                Le projet est actuellement au statut « {{ $projet->libelleStatut() }} ».
            </p>
        </div>

        <x-card padding="p-6 sm:p-8">
            <form method="POST" action="{{ route('projets.update', $projet) }}" class="space-y-5" novalidate>
                @csrf
                @method('PUT')

                <x-field
                    name="titre"
                    label="Titre"
                    type="text"
                    :value="$projet->titre"
                    :required="true"
                    maxlength="200"
                />

                <x-field
                    name="resume"
                    label="Résumé"
                    type="textarea"
                    :value="$projet->resume"
                    :rows="4"
                    :required="true"
                />

                <x-field
                    name="equipe"
                    label="Équipe"
                    type="textarea"
                    :value="$projet->equipe"
                    :rows="3"
                    :required="true"
                />

                <x-field
                    name="domaine_id"
                    label="Domaine"
                    type="select"
                    :value="$projet->domaine_id"
                    :required="true"
                    :options="$domaines->pluck('nom', 'id')"
                    placeholder="Sélectionner un domaine"
                />

                <div class="flex flex-col gap-3 pt-2 sm:flex-row">
                    <x-button type="submit" variant="primary" class="w-full sm:w-auto">
                        Enregistrer les modifications
                    </x-button>
                    <x-button :href="route('projets.index')" variant="secondary" class="w-full sm:w-auto">
                        Annuler
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
