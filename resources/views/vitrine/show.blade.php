@extends('layouts.app')

@section('title', $projet->titre.' — Sahel Innov')

@section('content')
    <div class="mx-auto w-full max-w-3xl">
        <div class="mb-6">
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-amber-700">
                Vitrine publique
            </p>
            <h1 class="mt-1 break-words text-2xl font-semibold tracking-tight text-slate-900">
                {{ $projet->titre }}
            </h1>
            <p class="mt-2 text-sm text-slate-600">
                Domaine :
                <span class="font-medium text-slate-800">{{ $projet->domaine->nom }}</span>
            </p>
        </div>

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

        <div class="mt-6">
            <x-button :href="route('vitrine.index')" variant="secondary" class="w-full sm:w-auto">
                Retour à la vitrine
            </x-button>
        </div>
    </div>
@endsection
