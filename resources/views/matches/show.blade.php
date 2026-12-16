@extends('layouts.spectator')

@section('title', $match->home_team . ' vs ' . $match->away_team)

@section('content')
    <div class="mb-6">
        @if(Route::has('matches.index'))
            <a href="{{ route('matches.index') }}" class="inline-flex items-center text-xs font-medium text-slate-400 hover:text-white transition-colors">
                ← Retour au catalogue des matchs
            </a>
        @endif
    </div>

    {{-- Match Header Card --}}
    <section class="glass-panel p-6 sm:p-8 mb-8">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-white/5 text-slate-300 border border-white/10">
                {{ $match->stage }}
            </span>
            <span class="text-sm font-medium text-slate-400">
                {{ \Carbon\Carbon::parse($match->match_date)->format('d/m/Y à H:i') }}
            </span>
        </div>

        <h1 class="text-2xl sm:text-4xl font-semibold tracking-tight text-white">
            {{ $match->home_team }} <span class="text-slate-500 font-normal">vs</span> {{ $match->away_team }}
        </h1>

        <div class="mt-5 pt-5 border-t border-white/10 grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
            <div>
                <span class="block text-xs text-slate-500">Stade</span>
                <span class="font-medium text-slate-100">{{ $match->stadium->name }}</span>
            </div>
            <div>
                <span class="block text-xs text-slate-500">Ville & Adresse</span>
                <span class="font-medium text-slate-100">{{ $match->stadium->city }}</span>
                @if($match->stadium->address)
                    <span class="block text-xs text-slate-500">{{ $match->stadium->address }}</span>
                @endif
            </div>
            <div>
                <span class="block text-xs text-slate-500">Capacité totale</span>
                <span class="font-medium text-slate-100">{{ number_format((int) $match->stadium->total_capacity, 0, ',', ' ') }} places</span>
            </div>
        </div>
    </section>

    {{-- Interactive Zone Selector & Summary (Controlled by resources/js/features/seatSelector.js) --}}
    <section id="seat-selector-app" class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        <div class="lg:col-span-2 space-y-3">
            <h2 class="text-lg font-semibold text-white mb-3">1. Sélectionnez votre zone</h2>

            @forelse($match->matchZones as $matchZone)
                @php
                    $isSoldOut = $matchZone->available_seats <= 0;
                @endphp
                <button type="button"
                        class="zone-card glass-card w-full text-left border-2 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-400 {{ $isSoldOut ? 'opacity-50 cursor-not-allowed' : 'hover:border-white/25 cursor-pointer' }}"
                        data-zone-id="{{ $matchZone->id }}"
                        data-zone-name="{{ $matchZone->zone->name }}"
                        data-price="{{ (float) $matchZone->price }}"
                        data-available="{{ (int) $matchZone->available_seats }}"
                        aria-pressed="false"
                        @disabled($isSoldOut)>
                    <div>
                        <div class="flex items-center gap-2.5">
                            <span class="text-base font-semibold text-white">{{ $matchZone->zone->name }}</span>
                            @if($isSoldOut)
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-medium bg-rose-400/10 text-rose-300 border border-rose-400/20">
                                    Complet
                                </span>
                            @elseif($matchZone->available_seats <= 20)
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-medium bg-rose-400/10 text-rose-300 border border-rose-400/20">
                                    Dernières places
                                </span>
                            @endif
                        </div>
                        <p class="mt-1 text-xs text-slate-400">
                            {{ number_format((int) $matchZone->available_seats, 0, ',', ' ') }} place(s) disponible(s) sur {{ number_format((int) $matchZone->zone->capacity, 0, ',', ' ') }}
                        </p>
                    </div>

                    <div class="sm:text-right">
                        <span class="block text-xl font-semibold text-white">
                            {{ number_format((float) $matchZone->price, 0, ',', ' ') }} <span class="text-xs font-medium text-slate-400">MAD</span>
                        </span>
                        <span class="text-[11px] text-slate-500">par billet</span>
                    </div>
                </button>
            @empty
                <div class="glass-panel p-8 text-center text-sm text-slate-400">
                    Aucune zone n'est configurée pour ce match.
                </div>
            @endforelse
        </div>

        {{-- Order Summary & Quantity Card --}}
        <aside class="glass-panel p-6 sticky top-24">
            <h2 class="text-base font-semibold text-white mb-4">2. Récapitulatif</h2>

            @if(Route::has('booking.checkout'))
            <form id="zone-booking-form" method="GET" action="{{ route('booking.checkout') }}" class="space-y-5">
                <input type="hidden" id="selected-zone-id" name="match_zone_id" value="">

                <div class="rounded-xl border border-white/10 bg-black/20 p-4 space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-slate-400">Zone choisie</span>
                        <span id="summary-zone-name" class="font-medium text-slate-100">Aucune</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Prix unitaire</span>
                        <span id="summary-unit-price" class="font-medium text-slate-100">—</span>
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label for="ticket-quantity" class="text-xs font-medium text-slate-300">Nombre de billets</label>
                        <span id="summary-available-hint" class="text-[11px] text-slate-500">Max 4 par commande</span>
                    </div>

                    <div class="flex items-center justify-between rounded-xl border border-white/10 bg-black/20 p-1">
                        <button type="button"
                                id="qty-decrease"
                                disabled
                                class="w-10 h-9 rounded-lg text-lg font-medium text-slate-300 hover:bg-white/10 disabled:opacity-30 transition">
                            −
                        </button>
                        <input type="number"
                               id="ticket-quantity"
                               name="quantity"
                               value="1"
                               min="1"
                               max="4"
                               readonly
                               class="w-16 text-center border-0 focus:ring-0 text-sm font-semibold text-white bg-transparent">
                        <button type="button"
                                id="qty-increase"
                                disabled
                                class="w-10 h-9 rounded-lg text-lg font-medium text-slate-300 hover:bg-white/10 disabled:opacity-30 transition">
                            +
                        </button>
                    </div>
                </div>

                <div class="pt-4 border-t border-white/10 flex items-baseline justify-between">
                    <span class="text-sm font-medium text-slate-400">Total à payer</span>
                    <span id="summary-total-price" class="text-2xl font-semibold text-white">0 MAD</span>
                </div>

                @auth
                    <button type="submit"
                            id="proceed-checkout-btn"
                            disabled
                            class="w-full py-3 px-4 rounded-xl text-sm font-semibold bg-emerald-500 text-slate-950 hover:bg-emerald-400 disabled:bg-white/10 disabled:text-slate-500 disabled:cursor-not-allowed transition">
                        Continuer vers le paiement
                    </button>
                @else
                    @if(Route::has('login'))
                        <a href="{{ route('login') }}"
                           class="block w-full text-center py-3 px-4 rounded-xl text-sm font-medium bg-white text-slate-950 hover:bg-slate-200 transition">
                            Se connecter pour réserver
                        </a>
                    @else
                        <p class="text-center text-xs text-slate-400">La réservation nécessite un compte.</p>
                    @endif
                @endauth

                <p class="text-[11px] text-slate-500 text-center">
                    Un délai de 10 minutes est accordé pour finaliser le paiement.
                </p>
            </form>
            @else
                <p class="rounded-xl border border-rose-400/20 bg-rose-400/5 p-4 text-sm text-rose-200">
                    La réservation de ce match est temporairement indisponible.
                </p>
            @endif
        </aside>
    </section>
@endsection