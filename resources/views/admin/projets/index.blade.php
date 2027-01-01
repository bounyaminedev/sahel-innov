@extends('layouts.app')

@section('title', 'Projets soumis — Administration — Sahel Innov')

@section('content')
    <div class="space-y-6">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-amber-700">
                Administration
            </p>
            <h1 class="mt-1 text-2xl font-semibold tracking-tight text-slate-900">Projets soumis</h1>
            <p class="mt-2 text-sm text-slate-600">
                Examinez les projets en attente de validation et validez-les ou rejetez-les avec un motif.
            </p>
        </div>

        @if ($projets->isEmpty())
            <x-card padding="px-6 py-10">
                <p class="text-center text-sm text-slate-600">
                    Aucun projet soumis pour le moment.
                </p>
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
                                <dl class="mt-2 space-y-1 text-sm text-slate-600">
                                    <div>
                                        <dt class="inline font-medium text-slate-700">Porteur :</dt>
                                        <dd class="inline">{{ $projet->porteur->name }}</dd>
                                    </div>
                                    <div>
                                        <dt class="inline font-medium text-slate-700">Domaine :</dt>
                                        <dd class="inline">{{ $projet->domaine->nom }}</dd>
                                    </div>
                                    @if ($projet->updated_at)
                                        <div>
                                            <dt class="inline font-medium text-slate-700">Soumis le :</dt>
                                            <dd class="inline">{{ $projet->updated_at->format('d/m/Y à H:i') }}</dd>
                                        </div>
                                    @endif
                                </dl>
                            </div>

                            <x-status-badge
                                :statut="$projet->statut"
                                :libelle="$projet->libelleStatut()"
                            />
                        </div>

                        <dl class="mt-4 grid gap-4 rounded-lg bg-stone-50 p-4 sm:grid-cols-2">
                            <div>
                                <dt class="text-sm font-semibold text-slate-700">Résumé</dt>
                                <dd class="mt-1 whitespace-pre-line break-words text-sm text-slate-800">
                                    {{ $projet->resume }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-semibold text-slate-700">Équipe</dt>
                                <dd class="mt-1 whitespace-pre-line break-words text-sm text-slate-800">
                                    {{ $projet->equipe }}
                                </dd>
                            </div>
                        </dl>

                        <div class="mt-5 flex flex-col gap-4 border-t border-stone-100 pt-4 lg:flex-row lg:items-start">
                            <form method="POST" action="{{ route('admin.projets.valider', $projet) }}" class="w-full lg:w-auto">
                                @csrf
                                <x-button type="submit" variant="primary" class="w-full lg:w-auto">
                                    Valider
                                </x-button>
                            </form>

                            <form method="POST" action="{{ route('admin.projets.rejeter', $projet) }}" class="w-full space-y-3" novalidate>
                                @csrf
                                <x-field
                                    name="motif_rejet"
                                    id="motif_rejet_{{ $projet->id }}"
                                    label="Motif de rejet"
                                    type="textarea"
                                    :rows="2"
                                    :required="true"
                                />
                                <x-button type="submit" variant="danger" class="w-full sm:w-auto">
                                    Rejeter le projet
                                </x-button>
                            </form>
                        </div>
                    </x-card>
                @endforeach
            </div>

            <div>
                {{ $projets->links() }}
            </div>
        @endif
    </div>
@endsection
