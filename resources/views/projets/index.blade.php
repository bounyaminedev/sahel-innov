@extends('layouts.app')

@section('title', 'Mes projets — Sahel Innov')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">Mes projets</h1>
            <p class="mt-1 text-sm text-slate-600">
                Retrouvez vos projets et suivez leur statut de validation.
            </p>
        </div>

        @can('create', App\Models\Projet::class)
            <a
                href="{{ route('projets.create') }}"
                class="inline-flex w-full items-center justify-center rounded-md bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2 sm:w-auto"
            >
                Créer un projet
            </a>
        @endcan
    </div>

    @if ($projets->isEmpty())
        <div class="mt-6 rounded-md border border-slate-200 bg-white px-4 py-6 text-center text-sm text-slate-600">
            Vous n'avez encore aucun projet.
        </div>
    @else
        <ul class="mt-6 space-y-4">
            @foreach ($projets as $projet)
                <li class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                        <div class="min-w-0">
                            <h2 class="break-words text-lg font-semibold text-slate-900">
                                {{ $projet->titre }}
                            </h2>
                            <p class="mt-1 text-sm text-slate-600">
                                Domaine : {{ $projet->domaine->nom }}
                            </p>
                        </div>

                        <span class="inline-flex w-fit shrink-0 rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                            {{ $projet->libelleStatut() }}
                        </span>
                    </div>

                    @if ($projet->statut === App\Models\Projet::STATUT_REJETE && $projet->motif_rejet)
                        <p class="mt-3 rounded-md border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-800">
                            <span class="font-semibold">Motif de rejet :</span>
                            {{ $projet->motif_rejet }}
                        </p>
                    @endif

                    <div class="mt-4 flex flex-wrap gap-2">
                        <a
                            href="{{ route('projets.show', $projet) }}"
                            class="inline-flex items-center rounded-md border border-slate-300 bg-white px-3 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
                        >
                            Voir le détail
                        </a>

                        @can('update', $projet)
                            <a
                                href="{{ route('projets.edit', $projet) }}"
                                class="inline-flex items-center rounded-md border border-slate-300 bg-white px-3 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
                            >
                                Modifier
                            </a>
                        @endcan

                        @can('soumettre', $projet)
                            <form method="POST" action="{{ route('projets.soumettre', $projet) }}">
                                @csrf
                                <button
                                    type="submit"
                                    class="inline-flex items-center rounded-md bg-emerald-700 px-3 py-2 text-sm font-semibold text-white transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2"
                                >
                                    Soumettre
                                </button>
                            </form>
                        @endcan
                    </div>
                </li>
            @endforeach
        </ul>

        <div class="mt-6">
            {{ $projets->links() }}
        </div>
    @endif
@endsection
