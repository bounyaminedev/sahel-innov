@extends('layouts.app')

@section('title', 'Suivi — '.$projet->titre.' — Sahel Innov')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div class="min-w-0">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-amber-700">
                    Suivi de projet
                </p>
                <h1 class="mt-1 break-words text-2xl font-semibold tracking-tight text-slate-900">
                    {{ $projet->titre }}
                </h1>
                <p class="mt-2 text-sm text-slate-600">
                    Domaine :
                    <span class="font-medium text-slate-800">{{ $projet->domaine->nom }}</span>
                </p>
                <p class="mt-1 text-sm text-slate-600">
                    Mentor :
                    <span class="font-medium text-slate-800">
                        {{ $projet->mentor?->name ?? 'Aucun mentor' }}
                    </span>
                </p>
            </div>

            <x-status-badge
                :statut="$projet->statut"
                :libelle="$projet->libelleStatut()"
            />
        </div>

        <x-card title="Avancement" subtitle="Calculé à partir des jalons terminés">
            <div class="flex flex-col gap-1 sm:flex-row sm:items-baseline sm:justify-between">
                <p class="text-3xl font-semibold tracking-tight text-emerald-900">
                    {{ $avancement }} %
                </p>
                <p class="text-sm text-slate-600">
                    {{ $jalonsTermines }} sur {{ $totalJalons }} jalon{{ $totalJalons > 1 ? 's' : '' }} terminé{{ $jalonsTermines > 1 ? 's' : '' }}
                </p>
            </div>

            <div
                class="mt-4 h-2.5 w-full overflow-hidden rounded-full bg-stone-200"
                role="progressbar"
                aria-label="Avancement du projet"
                aria-valuemin="0"
                aria-valuemax="100"
                aria-valuenow="{{ $avancement }}"
                aria-valuetext="{{ $avancement }} %"
            >
                <div
                    class="h-full rounded-full bg-emerald-700"
                    style="width: {{ $avancement }}%;"
                ></div>
            </div>
        </x-card>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="text-lg font-semibold text-slate-900">Jalons</h2>

            <x-button
                :href="route('projets.show', $projet)"
                variant="secondary"
                size="sm"
                class="w-full sm:w-auto"
            >
                Retour au projet
            </x-button>
        </div>

        @if ($projet->jalons->isEmpty())
            <x-card padding="px-6 py-10">
                <p class="text-center text-sm text-slate-600">
                    Aucun jalon n’est défini pour ce projet.
                </p>
            </x-card>
        @else
            <div class="space-y-4">
                @foreach ($projet->jalons as $jalon)
                    <x-card id="jalon-{{ $jalon->id }}" padding="p-5 sm:p-6">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div class="min-w-0">
                                <h3 class="break-words text-base font-semibold text-slate-900">
                                    {{ $jalon->titre }}
                                </h3>
                                <p class="mt-1 text-sm text-slate-600">
                                    Échéance :
                                    <span class="font-medium text-slate-800">
                                        {{ $jalon->echeance ? $jalon->echeance->format('d/m/Y') : 'Non définie' }}
                                    </span>
                                </p>
                            </div>

                            <span @class([
                                'inline-flex w-fit shrink-0 items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset',
                                'bg-emerald-100 text-emerald-900 ring-emerald-200' => $jalon->termine,
                                'bg-stone-100 text-slate-700 ring-stone-200' => ! $jalon->termine,
                            ])>
                                {{ $jalon->termine ? 'Terminé' : 'Non terminé' }}
                            </span>
                        </div>

                        <div class="mt-4 border-t border-stone-100 pt-4">
                            <h4 class="text-sm font-semibold text-slate-800">Commentaires</h4>

                            @if ($jalon->commentaires->isEmpty())
                                <p class="mt-2 text-sm text-slate-500">Aucun commentaire pour ce jalon.</p>
                            @else
                                <ul class="mt-3 space-y-3">
                                    @foreach ($jalon->commentaires as $commentaire)
                                        <li class="rounded-lg bg-stone-50 px-4 py-3">
                                            <div class="flex flex-col gap-1 sm:flex-row sm:items-baseline sm:justify-between">
                                                <p class="break-words text-sm font-semibold text-slate-900">
                                                    {{ $commentaire->auteur->name }}
                                                </p>
                                                <p class="text-xs text-slate-500">
                                                    {{ $commentaire->created_at?->format('d/m/Y') }}
                                                </p>
                                            </div>
                                            <p class="mt-1 whitespace-pre-line break-words text-sm text-slate-700">
                                                {{ $commentaire->contenu }}
                                            </p>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif

                            @can('commenter', $projet)
                                <form
                                    method="POST"
                                    action="{{ route('projets.jalons.commentaires.store', [$projet, $jalon]) }}"
                                    class="mt-4 space-y-3"
                                    novalidate
                                >
                                    @csrf

                                    <x-field
                                        name="contenu"
                                        id="contenu_{{ $jalon->id }}"
                                        label="Ajouter un commentaire"
                                        type="textarea"
                                        :rows="3"
                                        :required="true"
                                    />

                                    <x-button type="submit" variant="primary" size="sm" class="w-full sm:w-auto">
                                        Commenter le jalon
                                    </x-button>
                                </form>
                            @endcan
                        </div>

                        @can('gererJalons', $projet)
                            <div class="mt-4 space-y-4 border-t border-stone-100 pt-4">
                                <form
                                    method="POST"
                                    action="{{ route('projets.jalons.update', [$projet, $jalon]) }}"
                                    class="space-y-3"
                                    novalidate
                                >
                                    @csrf
                                    @method('PUT')

                                    <div class="grid gap-3 sm:grid-cols-[minmax(0,1fr)_12rem]">
                                        <x-field
                                            name="titre"
                                            id="titre_{{ $jalon->id }}"
                                            label="Titre"
                                            type="text"
                                            :value="$jalon->titre"
                                            :required="true"
                                            maxlength="200"
                                        />

                                        <x-field
                                            name="echeance"
                                            id="echeance_{{ $jalon->id }}"
                                            label="Échéance (facultative)"
                                            type="date"
                                            :value="$jalon->echeance?->format('Y-m-d')"
                                        />
                                    </div>

                                    <x-button type="submit" variant="secondary" size="sm" class="w-full sm:w-auto">
                                        Enregistrer le jalon
                                    </x-button>
                                </form>

                                <form method="POST" action="{{ route('projets.jalons.terminer', [$projet, $jalon]) }}">
                                    @csrf
                                    @method('PATCH')

                                    <x-button
                                        type="submit"
                                        :variant="$jalon->termine ? 'secondary' : 'primary'"
                                        size="sm"
                                        class="w-full sm:w-auto"
                                    >
                                        {{ $jalon->termine ? 'Marquer comme non terminé' : 'Marquer comme terminé' }}
                                    </x-button>
                                </form>
                            </div>
                        @endcan
                    </x-card>
                @endforeach
            </div>
        @endif

        @can('gererJalons', $projet)
            <x-card title="Ajouter un jalon" subtitle="Le nouveau jalon est créé comme non terminé">
                <form
                    method="POST"
                    action="{{ route('projets.jalons.store', $projet) }}"
                    class="space-y-4"
                    novalidate
                >
                    @csrf

                    <div class="grid gap-4 sm:grid-cols-[minmax(0,1fr)_14rem]">
                        <x-field
                            name="titre"
                            id="nouveau_jalon_titre"
                            label="Titre"
                            type="text"
                            :required="true"
                            maxlength="200"
                        />

                        <x-field
                            name="echeance"
                            id="nouveau_jalon_echeance"
                            label="Échéance (facultative)"
                            type="date"
                        />
                    </div>

                    <x-button type="submit" variant="primary" class="w-full sm:w-auto">
                        Ajouter le jalon
                    </x-button>
                </form>
            </x-card>
        @endcan
    </div>
@endsection
