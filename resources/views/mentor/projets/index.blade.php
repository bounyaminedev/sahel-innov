@extends('layouts.app')

@section('title', 'Mes projets — Mentor — Sahel Innov')

@section('content')
    <div class="space-y-6">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-amber-700">
                Espace mentor
            </p>
            <h1 class="mt-1 text-2xl font-semibold tracking-tight text-slate-900">Mes projets</h1>
            <p class="mt-2 text-sm text-slate-600">
                Retrouvez les projets validés qui vous sont attribués et ouvrez leur suivi.
            </p>
        </div>

        @if ($projets->isEmpty())
            <x-card padding="px-6 py-10">
                <div class="mx-auto max-w-md text-center">
                    <p class="text-base font-semibold text-slate-800">
                        Aucun projet ne vous est attribué pour le moment.
                    </p>
                    <p class="mt-1 text-sm text-slate-600">
                        Un administrateur doit vous attribuer un projet validé pour que vous puissiez suivre ses jalons et les commenter.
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

                        <div class="mt-5 border-t border-stone-100 pt-4">
                            <x-button
                                :href="route('projets.suivi', $projet)"
                                variant="primary"
                                size="sm"
                                class="w-full sm:w-auto"
                            >
                                Ouvrir le suivi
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
