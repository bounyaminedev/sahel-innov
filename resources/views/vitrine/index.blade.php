@extends('layouts.app')

@section('title', 'Vitrine des projets — Sahel Innov')

@section('content')
    <div class="space-y-6">
        <div class="max-w-2xl">
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-amber-700">
                Vitrine publique
            </p>
            <h1 class="mt-1 text-2xl font-semibold tracking-tight text-slate-900">Projets validés</h1>
            <p class="mt-2 text-sm text-slate-600">
                Découvrez les projets étudiants validés par l’ENSPM. Recherchez par mot-clé ou filtrez par domaine.
            </p>
        </div>

        <x-card padding="p-5 sm:p-6">
            <form method="GET" action="{{ route('vitrine.index') }}" class="space-y-4" role="search">
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-field
                        name="recherche"
                        label="Recherche"
                        type="search"
                        :value="$recherche"
                        placeholder="Titre, résumé ou équipe"
                    />

                    <x-field
                        name="domaine"
                        label="Domaine"
                        type="select"
                        :value="$domaine"
                        :options="$domaines->pluck('nom', 'id')"
                        placeholder="Tous les domaines"
                    />
                </div>

                <div class="flex flex-col gap-2 sm:flex-row sm:flex-wrap">
                    <x-button type="submit" variant="primary" class="w-full sm:w-auto">
                        Rechercher
                    </x-button>
                    <x-button :href="route('vitrine.index')" variant="secondary" class="w-full sm:w-auto">
                        Réinitialiser
                    </x-button>
                </div>
            </form>
        </x-card>

        @if ($projets->isEmpty())
            <x-card padding="px-6 py-10">
                <p class="text-center text-sm text-slate-600">
                    @if ($recherche !== '' || $domaine !== '')
                        Aucun projet ne correspond à votre recherche.
                    @else
                        Aucun projet validé n’est disponible pour le moment.
                    @endif
                </p>
            </x-card>
        @else
            <p class="text-sm text-slate-600">
                {{ $projets->total() }} projet{{ $projets->total() > 1 ? 's' : '' }} validé{{ $projets->total() > 1 ? 's' : '' }}
            </p>

            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($projets as $projet)
                    <x-card :title="$projet->titre" :subtitle="$projet->domaine->nom">
                        <p class="whitespace-pre-line break-words text-sm text-slate-700">
                            {{ $projet->resume }}
                        </p>

                        <div class="mt-5">
                            <x-button
                                :href="route('vitrine.show', $projet)"
                                variant="secondary"
                                size="sm"
                                class="w-full sm:w-auto"
                            >
                                Voir la fiche
                            </x-button>
                        </div>
                    </x-card>
                @endforeach
            </div>

            <div class="pt-2">
                {{ $projets->links() }}
            </div>
        @endif
    </div>
@endsection
