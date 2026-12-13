<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Billetterie') — Coupe du Monde 2030 Maroc</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased flex flex-col">
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30 print:hidden">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('matches.index') }}" class="flex items-center gap-2.5 group">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-slate-900 text-white text-xs font-bold tracking-tight">
                    30
                </span>
                <div class="leading-tight">
                    <span class="block text-sm font-semibold tracking-tight text-slate-900 group-hover:text-emerald-700 transition">
                        Morocco 2030
                    </span>
                    <span class="block text-[11px] text-slate-500">Billetterie officielle</span>
                </div>
            </a>

            <nav class="flex items-center gap-1 sm:gap-2 text-sm">
                <a href="{{ route('matches.index') }}"
                   class="px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('matches.*') ? 'bg-slate-100 text-slate-900' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                    Matchs
                </a>

                @auth
                    <a href="{{ route('tickets.index') }}"
                       class="px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('tickets.*') ? 'bg-slate-100 text-slate-900' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                        Mes billets
                    </a>

                    <div class="hidden sm:flex items-center gap-2 pl-3 ml-1 border-l border-slate-200">
                        <span class="text-xs text-slate-500">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="px-3 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition">
                                Déconnexion
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}"
                       class="px-3 py-2 rounded-lg font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition">
                        Connexion
                    </a>
                    <a href="{{ route('register') }}"
                       class="px-3.5 py-2 rounded-lg font-medium bg-slate-900 text-white hover:bg-slate-800 transition">
                        S'inscrire
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="flex-1 w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
        @if(session('success'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3.5 text-sm text-emerald-900 flex items-start gap-3 print:hidden">
                <span class="mt-0.5 inline-block w-2 h-2 rounded-full bg-emerald-600 shrink-0"></span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3.5 text-sm text-rose-900 flex items-start gap-3 print:hidden">
                <span class="mt-0.5 inline-block w-2 h-2 rounded-full bg-rose-600 shrink-0"></span>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-slate-200 bg-white mt-12 print:hidden">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
            <p>Coupe du Monde 2030 — Maroc · Plateforme de réservation</p>
            <p>Paiement simulé à des fins académiques</p>
        </div>
    </footer>
</body>
</html>