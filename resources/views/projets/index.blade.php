@extends('layouts.app')

@section('title', 'Mes projets — Sahel Innov')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div class="max-w-2xl">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-amber-700">
                    Projets étudiants
                </p>
                <h1 class="mt-1 text-2xl font-semibold tracking-tight text-slate-900">Mes projets</h1>
                <p class="mt-2 text-sm text-slate-600">
                    Retrouvez vos projets et suivez leur statut de validation.
                </p>
            </div>

            @can('create', App\Models\Projet::class)
                <x-button :href="route('projets.create')" variant="primary" class="w-full sm:w-auto">
                    Créer un projet
                </x-button>
            @endcan
        </div>

        @if ($projets->isEmpty())
            <x-card padding="px-6 py-10">
                <div class="mx-auto max-w-md text-center">
                    <p class="text-base font-semibold text-slate-800">
                        Vous n'avez encore aucun projet.
                    </p>
                    <p class="mt-1 text-sm text-slate-600">
                        Créez un brouillon pour commencer à préparer votre projet d'incubation.
                    </p>
                </div>
            </x-card>
        @else
            <div class="space-y-4">
                @foreach ($projets as $projet)
                    <x-card padding="p-5 sm:p-6">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div class="min-w-0">
                                <h2 class="break-words text-lg font-semibold text-slate-900">
                                    {{ $projet->titre }}
                                </h2>
                                <p class="mt-1 text-sm text-slate-600">
                                    Domaine :
                                    <span class="font-medium text-slate-800">{{ $projet->domaine->nom }}</span>
                                </p>
                            </div>

                            <x-status-badge
                                :statut="$projet->statut"
                                :libelle="$projet->libelleStatut()"
                            />
                        </div>

                        @if ($projet->statut === App\Models\Projet::STATUT_REJETE && $projet->motif_rejet)
                            <x-alert type="error" title="Motif de rejet" class="mt-4">
                                {{ $projet->motif_rejet }}
                            </x-alert>
                        @endif

                        <div class="mt-5 flex flex-col gap-2 border-t border-stone-100 pt-4 sm:flex-row sm:flex-wrap sm:items-center">
                            <x-button
                                :href="route('projets.show', $projet)"
                                variant="secondary"
                                size="sm"
                                class="w-full sm:w-auto"
                            >
                                Voir le détail
                            </x-button>

                            @can('suivre', $projet)
                                <x-button
                                    :href="route('projets.suivi', $projet)"
                                    variant="primary"
                                    size="sm"
                                    class="w-full sm:w-auto"
                                >
                                    Suivi
                                </x-button>
                            @endcan

                            @can('update', $projet)
                                <x-button
                                    :href="route('projets.edit', $projet)"
                                    variant="secondary"
                                    size="sm"
                                    class="w-full sm:w-auto"
                                >
                                    Modifier
                                </x-button>
                            @endcan

                            @can('soumettre', $projet)
                                <form method="POST" action="{{ route('projets.soumettre', $projet) }}" class="w-full sm:w-auto">
                                    @csrf
                                    <x-button
                                        type="submit"
                                        variant="primary"
                                        size="sm"
                                        class="w-full sm:w-auto"
                                    >
                                        Soumettre
                                    </x-button>
                                </form>
                            @endcan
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
