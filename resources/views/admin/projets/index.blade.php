@extends('layouts.app')

@section('title', 'Projets soumis — Administration — Sahel Innov')

@section('content')
    <div>
        <h1 class="text-2xl font-semibold text-slate-900">Projets soumis</h1>
        <p class="mt-1 text-sm text-slate-600">
            Examinez les projets en attente de validation et validez-les ou rejetez-les avec un motif.
        </p>
    </div>

    @if ($projets->isEmpty())
        <div class="mt-6 rounded-md border border-slate-200 bg-white px-4 py-6 text-center text-sm text-slate-600">
            Aucun projet soumis pour le moment.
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
                                Porteur : {{ $projet->porteur->name }}
                            </p>
                            <p class="text-sm text-slate-600">
                                Domaine : {{ $projet->domaine->nom }}
                            </p>
                            @if ($projet->updated_at)
                                <p class="text-sm text-slate-600">
                                    Soumis le : {{ $projet->updated_at->format('d/m/Y à H:i') }}
                                </p>
                            @endif
                        </div>

                        <span class="inline-flex w-fit shrink-0 rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                            {{ $projet->libelleStatut() }}
                        </span>
                    </div>

                    <dl class="mt-4 space-y-3 rounded-md bg-slate-50 p-3">
                        <div>
                            <dt class="text-sm font-semibold text-slate-700">Résumé</dt>
                            <dd class="mt-1 whitespace-pre-line break-words text-sm text-slate-800">{{ $projet->resume }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-semibold text-slate-700">Équipe</dt>
                            <dd class="mt-1 whitespace-pre-line break-words text-sm text-slate-800">{{ $projet->equipe }}</dd>
                        </div>
                    </dl>

                    <div class="mt-4 flex flex-col gap-4 lg:flex-row lg:items-start">
                        <form method="POST" action="{{ route('admin.projets.valider', $projet) }}" class="w-full lg:w-auto">
                            @csrf
                            <button
                                type="submit"
                                class="inline-flex w-full items-center justify-center rounded-md bg-emerald-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2 lg:w-auto"
                            >
                                Valider
                            </button>
                        </form>

                        <form method="POST" action="{{ route('admin.projets.rejeter', $projet) }}" class="w-full space-y-2" novalidate>
                            @csrf
                            <label for="motif_rejet_{{ $projet->id }}" class="block text-sm font-medium text-slate-800">
                                Motif de rejet
                            </label>
                            <textarea
                                id="motif_rejet_{{ $projet->id }}"
                                name="motif_rejet"
                                rows="2"
                                required
                                class="block w-full rounded-md border border-slate-300 px-3 py-2 text-base text-slate-900 shadow-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20"
                            >{{ old('motif_rejet') }}</textarea>
                            @error('motif_rejet')
                                <p class="text-sm text-red-700">{{ $message }}</p>
                            @enderror
                            <button
                                type="submit"
                                class="inline-flex w-full items-center justify-center rounded-md border border-red-300 bg-white px-4 py-2 text-sm font-semibold text-red-700 transition hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-600 focus:ring-offset-2 sm:w-auto"
                            >
                                Rejeter le projet
                            </button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>

        <div class="mt-6">
            {{ $projets->links() }}
        </div>
    @endif
@endsection
