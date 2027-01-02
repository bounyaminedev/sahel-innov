<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#022c22">

        <title>@yield('title', 'Sahel Innov')</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="flex min-h-screen flex-col bg-stone-50 text-slate-900 antialiased">
        <a
            href="#contenu"
            class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-emerald-900 focus:shadow-lg focus:outline-none focus:ring-2 focus:ring-amber-500"
        >
            Aller au contenu
        </a>

        <header class="border-b-4 border-amber-500 bg-emerald-950 text-white shadow-sm">
            <div class="mx-auto w-full max-w-5xl px-4 py-3 sm:px-6">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <a
                        href="{{ url('/') }}"
                        class="inline-flex min-w-0 items-center gap-3 rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 focus-visible:ring-offset-2 focus-visible:ring-offset-emerald-950"
                    >
                        <span
                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-amber-500 text-sm font-bold tracking-tight text-emerald-950"
                            aria-hidden="true"
                        >
                            SI
                        </span>
                        <span class="min-w-0">
                            <span class="block text-base font-semibold leading-tight sm:text-lg">
                                Sahel Innov
                            </span>
                            <span class="hidden text-xs text-emerald-100 sm:block">
                                Incubation des projets étudiants de l’ENSPM
                            </span>
                        </span>
                    </a>

                    <nav
                        aria-label="Navigation principale"
                        class="flex w-full flex-wrap items-center gap-2 text-sm sm:w-auto sm:justify-end"
                    >
                        <a
                            href="{{ route('vitrine.index') }}"
                            @class([
                                'rounded-lg px-3 py-2 font-medium transition focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 focus-visible:ring-offset-2 focus-visible:ring-offset-emerald-950',
                                'bg-emerald-900 text-white' => request()->routeIs('vitrine.*'),
                                'text-emerald-50 hover:bg-emerald-900 hover:text-white' => ! request()->routeIs('vitrine.*'),
                            ])
                            @if (request()->routeIs('vitrine.*')) aria-current="page" @endif
                        >
                            Vitrine
                        </a>

                        @guest
                            <a
                                href="{{ route('connexion.create') }}"
                                @class([
                                    'rounded-lg px-3 py-2 font-medium transition focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 focus-visible:ring-offset-2 focus-visible:ring-offset-emerald-950',
                                    'bg-emerald-900 text-white' => request()->routeIs('connexion.*'),
                                    'text-emerald-50 hover:bg-emerald-900 hover:text-white' => ! request()->routeIs('connexion.*'),
                                ])
                                @if (request()->routeIs('connexion.*')) aria-current="page" @endif
                            >
                                Connexion
                            </a>

                            <x-button
                                :href="route('inscription.create')"
                                variant="accent"
                                size="sm"
                                class="w-full sm:w-auto"
                            >
                                Créer un compte
                            </x-button>
                        @else
                            @if (auth()->user()->isPorteur())
                                <a
                                    href="{{ route('projets.index') }}"
                                    @class([
                                        'rounded-lg px-3 py-2 font-medium transition focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 focus-visible:ring-offset-2 focus-visible:ring-offset-emerald-950',
                                        'bg-emerald-900 text-white' => request()->routeIs('projets.*'),
                                        'text-emerald-50 hover:bg-emerald-900 hover:text-white' => ! request()->routeIs('projets.*'),
                                    ])
                                    @if (request()->routeIs('projets.*')) aria-current="page" @endif
                                >
                                    Mes projets
                                </a>
                            @endif

                            @if (auth()->user()->isMentor())
                                <a
                                    href="{{ route('mentor.projets.index') }}"
                                    @class([
                                        'rounded-lg px-3 py-2 font-medium transition focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 focus-visible:ring-offset-2 focus-visible:ring-offset-emerald-950',
                                        'bg-emerald-900 text-white' => request()->routeIs('mentor.projets.*', 'projets.suivi', 'projets.show'),
                                        'text-emerald-50 hover:bg-emerald-900 hover:text-white' => ! request()->routeIs('mentor.projets.*', 'projets.suivi', 'projets.show'),
                                    ])
                                    @if (request()->routeIs('mentor.projets.*', 'projets.suivi', 'projets.show')) aria-current="page" @endif
                                >
                                    Mes projets
                                </a>
                            @endif

                            @if (auth()->user()->isAdministrateur())
                                <a
                                    href="{{ route('admin.projets.index') }}"
                                    @class([
                                        'rounded-lg px-3 py-2 font-medium transition focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 focus-visible:ring-offset-2 focus-visible:ring-offset-emerald-950',
                                        'bg-emerald-900 text-white' => request()->routeIs('admin.projets.index'),
                                        'text-emerald-50 hover:bg-emerald-900 hover:text-white' => ! request()->routeIs('admin.projets.index'),
                                    ])
                                    @if (request()->routeIs('admin.projets.index')) aria-current="page" @endif
                                >
                                    Administration des projets
                                </a>

                                @if (Route::has('admin.projets.mentors.index'))
                                    <a
                                        href="{{ route('admin.projets.mentors.index') }}"
                                        @class([
                                            'rounded-lg px-3 py-2 font-medium transition focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 focus-visible:ring-offset-2 focus-visible:ring-offset-emerald-950',
                                            'bg-emerald-900 text-white' => request()->routeIs('admin.projets.mentors.*', 'admin.projets.mentor.*'),
                                            'text-emerald-50 hover:bg-emerald-900 hover:text-white' => ! request()->routeIs('admin.projets.mentors.*', 'admin.projets.mentor.*'),
                                        ])
                                        @if (request()->routeIs('admin.projets.mentors.*', 'admin.projets.mentor.*')) aria-current="page" @endif
                                    >
                                        Attribution des mentors
                                    </a>
                                @endif

                                @if (Route::has('admin.comptes.index'))
                                    <a
                                        href="{{ route('admin.comptes.index') }}"
                                        @class([
                                            'rounded-lg px-3 py-2 font-medium transition focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 focus-visible:ring-offset-2 focus-visible:ring-offset-emerald-950',
                                            'bg-emerald-900 text-white' => request()->routeIs('admin.comptes.*'),
                                            'text-emerald-50 hover:bg-emerald-900 hover:text-white' => ! request()->routeIs('admin.comptes.*'),
                                        ])
                                        @if (request()->routeIs('admin.comptes.*')) aria-current="page" @endif
                                    >
                                        Administration des comptes
                                    </a>
                                @endif
                            @endif

                            <form method="POST" action="{{ route('deconnexion') }}" class="w-full sm:w-auto">
                                @csrf
                                <x-button
                                    type="submit"
                                    variant="inverse"
                                    size="sm"
                                    class="w-full sm:w-auto"
                                >
                                    Se déconnecter
                                </x-button>
                            </form>
                        @endguest
                    </nav>
                </div>
            </div>
        </header>

        <main id="contenu" class="mx-auto w-full max-w-5xl flex-1 px-4 py-8 sm:px-6">
            @if (session('status'))
                <x-alert type="success" class="mb-6">
                    {{ session('status') }}
                </x-alert>
            @endif

            @if ($errors->any())
                <x-alert
                    type="error"
                    title="Veuillez corriger les erreurs suivantes :"
                    class="mb-6"
                >
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </x-alert>
            @endif

            @yield('content')
        </main>

        <footer class="border-t border-stone-200 bg-white">
            <div class="mx-auto flex w-full max-w-5xl flex-col gap-1 px-4 py-5 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <p>Sahel Innov — Incubation des projets étudiants de l’ENSPM</p>
                <p>Interface en français</p>
            </div>
        </footer>
    </body>
</html>
