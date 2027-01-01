@extends('layouts.app')

@section('title', 'Comptes et rôles — Administration — Sahel Innov')

@section('content')
    @php
        $roles = [
            App\Models\User::ROLE_PORTEUR => 'Porteur',
            App\Models\User::ROLE_MENTOR => 'Mentor',
            App\Models\User::ROLE_ADMINISTRATEUR => 'Administrateur',
        ];

        $roleStyles = [
            App\Models\User::ROLE_PORTEUR => 'bg-stone-100 text-slate-700 ring-stone-200',
            App\Models\User::ROLE_MENTOR => 'bg-amber-100 text-amber-900 ring-amber-200',
            App\Models\User::ROLE_ADMINISTRATEUR => 'bg-emerald-100 text-emerald-900 ring-emerald-200',
        ];
    @endphp

    <div class="space-y-6">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-amber-700">
                Administration
            </p>
            <h1 class="mt-1 text-2xl font-semibold tracking-tight text-slate-900">Comptes et rôles</h1>
            <p class="mt-2 text-sm text-slate-600">
                Consultez les comptes inscrits et attribuez un rôle à chaque utilisateur.
            </p>
        </div>

        @if ($comptes->isEmpty())
            <x-card padding="px-6 py-10">
                <p class="text-center text-sm text-slate-600">
                    Aucun compte pour le moment.
                </p>
            </x-card>
        @else
            <div class="space-y-4">
                @foreach ($comptes as $compte)
                    <x-card padding="p-5 sm:p-6">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div class="min-w-0">
                                <h2 class="break-words text-lg font-semibold text-slate-900">
                                    {{ $compte->name }}
                                </h2>
                                <p class="mt-1 break-all text-sm text-slate-600">
                                    {{ $compte->email }}
                                </p>
                            </div>

                            <span class="inline-flex w-fit shrink-0 items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $roleStyles[$compte->role] ?? 'bg-stone-100 text-slate-700 ring-stone-200' }}">
                                {{ $roles[$compte->role] ?? $compte->role }}
                            </span>
                        </div>

                        @can('updateRole', $compte)
                            <form
                                method="POST"
                                action="{{ route('admin.comptes.role.update', $compte) }}"
                                class="mt-5 flex flex-col gap-3 border-t border-stone-100 pt-4 sm:flex-row sm:items-end"
                                novalidate
                            >
                                @csrf
                                @method('PATCH')

                                <div class="w-full sm:max-w-xs">
                                    <label
                                        for="role_{{ $compte->id }}"
                                        class="block text-sm font-medium text-slate-800"
                                    >
                                        Rôle
                                    </label>
                                    <select
                                        id="role_{{ $compte->id }}"
                                        name="role"
                                        required
                                        class="mt-1.5 block w-full rounded-lg border border-stone-300 bg-white px-3 py-2.5 text-base text-slate-900 shadow-sm transition focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-700/20"
                                    >
                                        @foreach ($roles as $valeur => $libelle)
                                            <option value="{{ $valeur }}" @selected($compte->role === $valeur)>
                                                {{ $libelle }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <x-button type="submit" variant="primary" class="w-full sm:w-auto">
                                    Mettre à jour
                                </x-button>
                            </form>
                        @endcan
                    </x-card>
                @endforeach
            </div>

            <div class="pt-2">
                {{ $comptes->links() }}
            </div>
        @endif
    </div>
@endsection
