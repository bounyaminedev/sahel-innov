@extends('layouts.app')

@section('title', 'Modifier le projet — Sahel Innov')

@section('content')
    <div class="mx-auto w-full max-w-2xl">
        <h1 class="text-2xl font-semibold text-slate-900">Modifier le projet</h1>
        <p class="mt-2 text-sm text-slate-600">
            Le projet est actuellement au statut « {{ $projet->libelleStatut() }} ».
        </p>

        <form method="POST" action="{{ route('projets.update', $projet) }}" class="mt-6 space-y-5" novalidate>
            @csrf
            @method('PUT')

            <div>
                <label for="titre" class="block text-sm font-medium text-slate-800">Titre</label>
                <input
                    id="titre"
                    name="titre"
                    type="text"
                    value="{{ old('titre', $projet->titre) }}"
                    required
                    maxlength="200"
                    class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-base text-slate-900 shadow-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
                >
                @error('titre')
                    <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="resume" class="block text-sm font-medium text-slate-800">Résumé</label>
                <textarea
                    id="resume"
                    name="resume"
                    rows="4"
                    required
                    class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-base text-slate-900 shadow-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
                >{{ old('resume', $projet->resume) }}</textarea>
                @error('resume')
                    <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="equipe" class="block text-sm font-medium text-slate-800">Équipe</label>
                <textarea
                    id="equipe"
                    name="equipe"
                    rows="3"
                    required
                    class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-base text-slate-900 shadow-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
                >{{ old('equipe', $projet->equipe) }}</textarea>
                @error('equipe')
                    <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="domaine_id" class="block text-sm font-medium text-slate-800">Domaine</label>
                <select
                    id="domaine_id"
                    name="domaine_id"
                    required
                    class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-base text-slate-900 shadow-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
                >
                    <option value="">Sélectionner un domaine</option>
                    @foreach ($domaines as $domaine)
                        <option
                            value="{{ $domaine->id }}"
                            @selected((string) old('domaine_id', $projet->domaine_id) === (string) $domaine->id)
                        >
                            {{ $domaine->nom }}
                        </option>
                    @endforeach
                </select>
                @error('domaine_id')
                    <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-3 sm:flex-row">
                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-md bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2"
                >
                    Enregistrer les modifications
                </button>
                <a
                    href="{{ route('projets.index') }}"
                    class="inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
                >
                    Annuler
                </a>
            </div>
        </form>
    </div>
@endsection
