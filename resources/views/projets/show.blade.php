@extends('layouts.app')

@section('title', $projet->titre.' — Sahel Innov')

@section('content')
    <div class="mx-auto w-full max-w-3xl">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
            <div class="min-w-0">
                <h1 class="break-words text-2xl font-semibold text-slate-900">{{ $projet->titre }}</h1>
                <p class="mt-1 text-sm text-slate-600">
                    Domaine : {{ $projet->domaine->nom }}
                </p>
            </div>

            <span class="inline-flex w-fit shrink-0 rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                {{ $projet->libelleStatut() }}
            </span>
        </div>

        @if ($projet->statut === App\Models\Projet::STATUT_REJETE && $projet->motif_rejet)
            <div class="mt-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                <p class="font-semibold">Motif de rejet</p>
                <p class="mt-1">{{ $projet->motif_rejet }}</p>
            </div>
        @endif

        <dl class="mt-6 space-y-4 rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <div>
                <dt class="text-sm font-semibold text-slate-700">Équipe</dt>
                <dd class="mt-1 whitespace-pre-line break-words text-sm text-slate-800">{{ $projet->equipe }}</dd>
            </div>
            <div>
                <dt class="text-sm font-semibold text-slate-700">Résumé</dt>
                <dd class="mt-1 whitespace-pre-line break-words text-sm text-slate-800">{{ $projet->resume }}</dd>
            </div>
        </dl>

        <div class="mt-6 flex flex-wrap gap-2">
            <a
                href="{{ route('projets.index') }}"
                class="inline-flex items-center rounded-md border border-slate-300 bg-white px-3 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
            >
                Retour à mes projets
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
    </div>
@endsection
