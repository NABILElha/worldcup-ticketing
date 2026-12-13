@extends('layouts.spectator')

@section('title', 'Paiement sécurisé')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('matches.show', $match) }}" class="inline-flex items-center text-xs font-medium text-slate-600 hover:text-slate-900">
            ← Modifier ma sélection
        </a>

        {{-- 10-Minute Reservation Countdown Timer (Controlled by seatSelector.js) --}}
        <div id="reservation-timer"
             class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs font-medium">
            <span>Temps restant pour réserver :</span>
            <span id="timer-display" class="font-mono text-sm font-bold">10:00</span>
        </div>
    </div>

    <div id="timer-expired-banner"
         class="hidden mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3.5 text-sm text-rose-900">
        Le délai de réservation de 10 minutes a expiré. Veuillez
        <a href="{{ route('matches.show', $match) }}" class="font-semibold underline">retourner sur la page du match</a>
        pour recommencer.
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        {{-- Simulated Payment Form (Controlled by resources/js/features/paymentForm.js) --}}
        <section class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-xl font-semibold text-slate-900">Paiement par carte</h1>
                    <p class="text-xs text-slate-500 mt-0.5">Simulation de paiement — aucune carte réelle ne sera débitée</p>
                </div>
                <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-[11px] font-medium text-slate-600">
                    Mode démo
                </span>
            </div>

            @if($errors->any())
                <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 p-4 text-xs text-rose-800 space-y-1">
                    @foreach($errors->all() as $error)
                        <p>• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form id="payment-form" method="POST" action="{{ route('booking.process') }}" novalidate class="space-y-5">
                @csrf
                <input type="hidden" name="match_zone_id" value="{{ $matchZone->id }}">
                <input type="hidden" name="quantity" value="{{ $quantity }}">

                <div>
                    <label for="cardholder_name" class="block text-xs font-medium text-slate-700 mb-1.5">
                        Nom du titulaire de la carte
                    </label>
                    <input type="text"
                           id="cardholder_name"
                           name="cardholder_name"
                           value="{{ old('cardholder_name', auth()->user()->name) }}"
                           placeholder="EX : NABIL EL HARIRI"
                           autocomplete="cc-name"
                           required
                           class="w-full rounded-xl border-slate-300 text-sm focus:border-slate-900 focus:ring-slate-900">
                    <p id="error-cardholder_name" class="mt-1 text-xs text-rose-600 hidden"></p>
                </div>

                <div>
                    <label for="card_number" class="block text-xs font-medium text-slate-700 mb-1.5">
                        Numéro de carte (16 chiffres)
                    </label>
                    <input type="text"
                           id="card_number"
                           name="card_number"
                           value="{{ old('card_number') }}"
                           placeholder="4532 1234 5678 9010"
                           inputmode="numeric"
                           maxlength="19"
                           autocomplete="cc-number"
                           required
                           class="w-full rounded-xl border-slate-300 text-sm font-mono tracking-wider focus:border-slate-900 focus:ring-slate-900">
                    <p id="error-card_number" class="mt-1 text-xs text-rose-600 hidden"></p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="card_expiry" class="block text-xs font-medium text-slate-700 mb-1.5">
                            Date d'expiration (MM/AA)
                        </label>
                        <input type="text"
                               id="card_expiry"
                               name="card_expiry"
                               value="{{ old('card_expiry') }}"
                               placeholder="08/29"
                               inputmode="numeric"
                               maxlength="5"
                               autocomplete="cc-exp"
                               required
                               class="w-full rounded-xl border-slate-300 text-sm font-mono focus:border-slate-900 focus:ring-slate-900">
                        <p id="error-card_expiry" class="mt-1 text-xs text-rose-600 hidden"></p>
                    </div>

                    <div>
                        <label for="card_cvv" class="block text-xs font-medium text-slate-700 mb-1.5">
                            Code CVV (3 chiffres)
                        </label>
                        <input type="text"
                               id="card_cvv"
                               name="card_cvv"
                               value="{{ old('card_cvv') }}"
                               placeholder="123"
                               inputmode="numeric"
                               maxlength="3"
                               autocomplete="cc-csc"
                               required
                               class="w-full rounded-xl border-slate-300 text-sm font-mono focus:border-slate-900 focus:ring-slate-900">
                        <p id="error-card_cvv" class="mt-1 text-xs text-rose-600 hidden"></p>
                    </div>
                </div>

                <button type="submit"
                        id="pay-submit-btn"
                        class="w-full py-3.5 px-4 rounded-xl text-sm font-medium bg-emerald-700 text-white hover:bg-emerald-800 disabled:opacity-60 disabled:cursor-not-allowed transition inline-flex items-center justify-center gap-2">
                    <svg id="pay-btn-spinner" class="hidden animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                    </svg>
                    <span id="pay-btn-text">Payer {{ number_format($totalAmount, 2, ',', ' ') }} MAD</span>
                </button>
            </form>
        </section>

        {{-- Order Summary Sidebar --}}
        <aside class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <h2 class="text-base font-semibold text-slate-900 mb-4">Résumé de la commande</h2>

            <div class="pb-4 border-b border-slate-100">
                <p class="text-xs font-medium text-emerald-700">{{ $match->stage }}</p>
                <p class="text-base font-semibold text-slate-900 mt-0.5">
                    {{ $match->home_team }} vs {{ $match->away_team }}
                </p>
                <p class="text-xs text-slate-500 mt-1">
                    {{ \Carbon\Carbon::parse($match->match_date)->format('d/m/Y à H:i') }}
                </p>
                <p class="text-xs text-slate-500">
                    {{ $match->stadium->name }} — {{ $match->stadium->city }}
                </p>
            </div>

            <div class="py-4 border-b border-slate-100 space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-slate-500">Zone</span>
                    <span class="font-medium text-slate-900">{{ $matchZone->zone->name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Quantité</span>
                    <span class="font-medium text-slate-900">{{ $quantity }} billet(s)</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Prix unitaire</span>
                    <span class="font-medium text-slate-900">{{ number_format((float) $matchZone->price, 2, ',', ' ') }} MAD</span>
                </div>
            </div>

            <div class="pt-4 flex items-baseline justify-between">
                <span class="text-sm font-medium text-slate-700">Total TTC</span>
                <span class="text-xl font-semibold text-slate-900">{{ number_format($totalAmount, 2, ',', ' ') }} MAD</span>
            </div>
        </aside>
    </div>
@endsection