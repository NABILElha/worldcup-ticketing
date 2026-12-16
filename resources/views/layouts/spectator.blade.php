<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Billetterie') — Coupe du Monde 2030 Maroc</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php($isMatchPage = request()->routeIs('matches.*'))
<body class="min-h-screen antialiased flex flex-col {{ $isMatchPage ? 'stadium-bg text-slate-100' : 'bg-slate-50 text-slate-900' }}">
    <header class="sticky top-0 z-30 border-b print:hidden {{ $isMatchPage ? 'border-white/10 bg-[#090a0f]/75 backdrop-blur-2xl' : 'bg-white border-slate-200' }}">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <a href="{{ route('matches.index') }}" class="flex items-center gap-2.5 group">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg {{ $isMatchPage ? 'bg-white text-slate-950' : 'bg-slate-900 text-white' }} text-xs font-bold tracking-tight">
                        30
                    </span>
                    <div class="leading-tight">
                        <span class="block text-sm font-semibold tracking-tight {{ $isMatchPage ? 'text-slate-100 group-hover:text-emerald-300' : 'text-slate-900 group-hover:text-emerald-700' }} transition">
                            Morocco 2030
                        </span>
                        <span class="block text-[11px] {{ $isMatchPage ? 'text-slate-400' : 'text-slate-500' }}">Billetterie officielle</span>
                    </div>
                </a>

            <nav class="flex items-center gap-1 sm:gap-2 text-sm">
                <a href="{{ route('matches.index') }}"
                   class="px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('matches.*') ? ($isMatchPage ? 'bg-white/10 text-white' : 'bg-slate-100 text-slate-900') : ($isMatchPage ? 'text-slate-300 hover:text-white hover:bg-white/5' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50') }}">
                    Matchs
                </a>

                @auth
                    <a href="{{ route('tickets.index') }}"
                       class="px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('tickets.*') ? ($isMatchPage ? 'bg-white/10 text-white' : 'bg-slate-100 text-slate-900') : ($isMatchPage ? 'text-slate-300 hover:text-white hover:bg-white/5' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50') }}">
                        Mes billets
                    </a>

                    <div class="hidden sm:flex items-center gap-2 pl-3 ml-1 border-l {{ $isMatchPage ? 'border-white/10' : 'border-slate-200' }}">
                        <span class="text-xs {{ $isMatchPage ? 'text-slate-400' : 'text-slate-500' }}">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="px-3 py-1.5 rounded-lg text-xs font-medium transition {{ $isMatchPage ? 'text-slate-300 hover:text-white hover:bg-white/10' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                                Déconnexion
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}"
                       class="px-3 py-2 rounded-lg font-medium transition {{ $isMatchPage ? 'text-slate-300 hover:text-white hover:bg-white/5' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                        Connexion
                    </a>
                    <a href="{{ route('register') }}"
                       class="px-3.5 py-2 rounded-lg font-medium transition {{ $isMatchPage ? 'bg-white text-slate-950 hover:bg-slate-200' : 'bg-slate-900 text-white hover:bg-slate-800' }}">
                        S'inscrire
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="flex-1 w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
        @if(session('success'))
            <div class="mb-6 rounded-xl border px-4 py-3.5 text-sm flex items-start gap-3 print:hidden {{ $isMatchPage ? 'border-emerald-400/25 bg-emerald-950/40 text-emerald-200' : 'border-emerald-200 bg-emerald-50 text-emerald-900' }}">
                <span class="mt-0.5 inline-block w-2 h-2 rounded-full shrink-0 {{ $isMatchPage ? 'bg-emerald-400' : 'bg-emerald-600' }}"></span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 rounded-xl border px-4 py-3.5 text-sm flex items-start gap-3 print:hidden {{ $isMatchPage ? 'border-rose-400/25 bg-rose-950/40 text-rose-200' : 'border-rose-200 bg-rose-50 text-rose-900' }}">
                <span class="mt-0.5 inline-block w-2 h-2 rounded-full shrink-0 {{ $isMatchPage ? 'bg-rose-400' : 'bg-rose-600' }}"></span>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="mt-12 border-t print:hidden {{ $isMatchPage ? 'border-white/10 bg-[#08090d]/65 text-slate-500' : 'border-slate-200 bg-white text-slate-500' }}">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs">
            <p>Coupe du Monde 2030 — Maroc · Plateforme de réservation</p>
            <p>Paiement simulé à des fins académiques</p>
        </div>
    </footer>
</body>
</html>