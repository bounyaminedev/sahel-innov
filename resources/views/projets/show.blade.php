@extends('layouts.app')

@section('title', $projet->titre.' — Sahel Innov')

@section('content')
    <div class="mx-auto w-full max-w-3xl">
        <div class="mb-6">
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-amber-700">
                Projets étudiants
            </p>
            <div class="mt-1 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div class="min-w-0">
                    <h1 class="break-words text-2xl font-semibold tracking-tight text-slate-900">
                        {{ $projet->titre }}
                    </h1>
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
        </div>

        @if ($projet->statut === App\Models\Projet::STATUT_REJETE && $projet->motif_rejet)
            <x-alert type="error" title="Motif de rejet" class="mb-6">
                {{ $projet->motif_rejet }}
            </x-alert>
        @endif

        <x-card padding="p-5 sm:p-6">
            <dl class="divide-y divide-stone-100">
                <div class="pb-5">
                    <dt class="text-sm font-semibold text-slate-700">Équipe</dt>
                    <dd class="mt-2 whitespace-pre-line break-words text-sm text-slate-800">
                        {{ $projet->equipe }}
                    </dd>
                </div>
                <div class="pt-5">
                    <dt class="text-sm font-semibold text-slate-700">Résumé</dt>
                    <dd class="mt-2 whitespace-pre-line break-words text-sm text-slate-800">
                        {{ $projet->resume }}
                    </dd>
                </div>
            </dl>
        </x-card>

        <div class="mt-6 flex flex-col gap-2 sm:flex-row sm:flex-wrap sm:items-center">
            <x-button
                :href="route('projets.index')"
                variant="secondary"
                class="w-full sm:w-auto"
            >
                Retour à mes projets
            </x-button>

            @can('suivre', $projet)
                <x-button
                    :href="route('projets.suivi', $projet)"
                    variant="primary"
                    class="w-full sm:w-auto"
                >
                    Suivi
                </x-button>
            @endcan

            @can('update', $projet)
                <x-button
                    :href="route('projets.edit', $projet)"
                    variant="secondary"
                    class="w-full sm:w-auto"
                >
                    Modifier
                </x-button>
            @endcan

            @can('soumettre', $projet)
                <form method="POST" action="{{ route('projets.soumettre', $projet) }}" class="w-full sm:w-auto">
                    @csrf
                    <x-button type="submit" variant="primary" class="w-full sm:w-auto">
                        Soumettre
                    </x-button>
                </form>
            @endcan
        </div>
    </div>
@endsection
