@extends('layouts.app')

@section('title', 'Attribution des mentors — Administration — Sahel Innov')

@section('content')
    <div class="space-y-6">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-amber-700">
                Administration
            </p>
            <h1 class="mt-1 text-2xl font-semibold tracking-tight text-slate-900">
                Attribution des mentors
            </h1>
            <p class="mt-2 text-sm text-slate-600">
                Attribuez ou remplacez le mentor des projets validés parmi les comptes ayant le rôle mentor.
            </p>
        </div>

        @if ($mentors->isEmpty())
            <x-alert type="warning" title="Aucun mentor disponible">
                Aucun compte n’a encore le rôle mentor. Attribuez ce rôle à un compte depuis la gestion des comptes avant de pouvoir encadrer un projet.
            </x-alert>
        @endif

        @if ($projets->isEmpty())
            <x-card padding="px-6 py-10">
                <p class="text-center text-sm text-slate-600">
                    Aucun projet validé à attribuer pour le moment.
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
                                    <div>
                                        <dt class="inline font-medium text-slate-700">Mentor actuel :</dt>
                                        <dd class="inline">{{ $projet->mentor?->name ?? 'Aucun mentor' }}</dd>
                                    </div>
                                </dl>
                            </div>

                            <x-status-badge
                                :statut="$projet->statut"
                                :libelle="$projet->libelleStatut()"
                            />
                        </div>

                        @if ($mentors->isNotEmpty())
                            <form
                                method="POST"
                                action="{{ route('admin.projets.mentor.update', $projet) }}"
                                class="mt-5 flex flex-col gap-3 border-t border-stone-100 pt-4 sm:flex-row sm:items-end"
                                novalidate
                            >
                                @csrf
                                @method('PATCH')

                                <x-field
                                    name="mentor_id"
                                    id="mentor_id_{{ $projet->id }}"
                                    label="Mentor"
                                    type="select"
                                    :value="$projet->mentor_id"
                                    :options="$mentors->pluck('name', 'id')"
                                    placeholder="Sélectionner un mentor"
                                    :required="true"
                                    class="w-full sm:max-w-md"
                                />

                                <x-button type="submit" variant="primary" class="w-full sm:w-auto">
                                    {{ $projet->mentor_id ? 'Remplacer le mentor' : 'Attribuer le mentor' }}
                                </x-button>
                            </form>
                        @endif
                    </x-card>
                @endforeach
            </div>

            <div class="pt-2">
                {{ $projets->links() }}
            </div>
        @endif
    </div>
@endsection
