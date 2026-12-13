@extends('layouts.spectator')

@section('title', 'Catalogue des matchs')

@section('content')
    <section class="mb-10">
        <p class="text-xs font-semibold uppercase tracking-widest text-emerald-700 mb-2">
            Coupe du Monde 2030 · Maroc
        </p>
        <h1 class="text-3xl sm:text-4xl font-semibold tracking-tight text-slate-900">
            Réservez vos places pour les matchs
        </h1>
        <p class="mt-2 text-sm sm:text-base text-slate-600 max-w-2xl">
            Consultez le calendrier officiel, filtrez par équipe, ville ou phase et obtenez vos billets numériques avec QR code instantanément.
        </p>
    </section>

    {{-- Smart Recommendations (Authenticated users only) --}}
    @auth
        @if($recommendedMatches->isNotEmpty())
            <section class="mb-12">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900">Recommandés pour vous</h2>
                        <p class="text-xs text-slate-500">Sélectionnés selon votre ville préférée et vos réservations précédentes</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    @foreach($recommendedMatches as $recMatch)
                        @php
                            $minPrice = $recMatch->matchZones->min('price');
                            $totalSeats = $recMatch->matchZones->sum('available_seats');
                            $reasons = $recMatch->getAttribute('recommendation_reasons') ?? [];
                        @endphp
                        <article class="bg-white rounded-2xl border border-emerald-200/80 p-5 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                            <div>
                                <div class="flex flex-wrap items-center gap-1.5 mb-3">
                                    @foreach($reasons as $reason)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-emerald-50 text-emerald-800 border border-emerald-200">
                                            {{ $reason }}
                                        </span>
                                    @endforeach
                                </div>

                                <p class="text-xs font-medium text-slate-500 mb-1">
                                    {{ $recMatch->stage }} · {{ \Carbon\Carbon::parse($recMatch->match_date)->format('d/m/Y · H:i') }}
                                </p>

                                <h3 class="text-lg font-semibold text-slate-900 leading-snug">
                                    {{ $recMatch->home_team }} <span class="text-slate-400 font-normal">vs</span> {{ $recMatch->away_team }}
                                </h3>

                                <p class="mt-1.5 text-xs text-slate-600">
                                    {{ $recMatch->stadium->name }} — {{ $recMatch->stadium->city }}
                                </p>
                            </div>

                            <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between">
                                <div>
                                    @if($minPrice !== null)
                                        <span class="block text-[11px] text-slate-500">À partir de</span>
                                        <span class="text-sm font-semibold text-slate-900">{{ number_format((float) $minPrice, 0, ',', ' ') }} MAD</span>
                                    @endif
                                </div>
                                <a href="{{ route('matches.show', $recMatch) }}"
                                   class="inline-flex items-center px-3.5 py-2 rounded-lg text-xs font-medium bg-slate-900 text-white hover:bg-slate-800 transition">
                                    {{ $totalSeats > 0 ? 'Réserver' : 'Complet' }}
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    @endauth

    {{-- Live Filter Bar (Controlled by resources/js/features/matchFilter.js) --}}
    <section id="match-catalog">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 mb-6 shadow-sm">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                <div class="lg:col-span-2">
                    <label for="filter-search" class="block text-xs font-medium text-slate-600 mb-1">Rechercher une équipe</label>
                    <input type="text"
                           id="filter-search"
                           placeholder="Ex : Maroc, Espagne, Portugal..."
                           autocomplete="off"
                           class="w-full rounded-xl border-slate-300 text-sm focus:border-slate-900 focus:ring-slate-900">
                </div>

                <div>
                    <label for="filter-city" class="block text-xs font-medium text-slate-600 mb-1">Ville</label>
                    <select id="filter-city"
                            class="w-full rounded-xl border-slate-300 text-sm focus:border-slate-900 focus:ring-slate-900">
                        <option value="">Toutes les villes</option>
                        @foreach($cities as $city)
                            <option value="{{ mb_strtolower($city) }}">{{ $city }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="filter-stage" class="block text-xs font-medium text-slate-600 mb-1">Phase</label>
                    <select id="filter-stage"
                            class="w-full rounded-xl border-slate-300 text-sm focus:border-slate-900 focus:ring-slate-900">
                        <option value="">Toutes les phases</option>
                        @foreach($stages as $stage)
                            <option value="{{ mb_strtolower($stage) }}">{{ $stage }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                <p>
                    <span id="match-count" class="font-semibold text-slate-900">{{ $matches->count() }}</span>
                    match(s) programmé(s)
                </p>
                <button type="button"
                        id="filter-reset"
                        class="text-slate-600 hover:text-slate-900 underline underline-offset-2 hidden">
                    Réinitialiser les filtres
                </button>
            </div>
        </div>

        {{-- Match Cards Grid --}}
        <div id="matches-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($matches as $match)
                @php
                    $minPrice = $match->matchZones->min('price');
                    $totalSeats = $match->matchZones->sum('available_seats');
                @endphp
                <article class="match-card bg-white rounded-2xl border border-slate-200 p-5 hover:border-slate-300 hover:shadow-sm transition flex flex-col justify-between"
                         data-teams="{{ mb_strtolower($match->home_team . ' ' . $match->away_team) }}"
                         data-city="{{ mb_strtolower($match->stadium->city ?? '') }}"
                         data-stage="{{ mb_strtolower($match->stage ?? '') }}">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-slate-100 text-slate-700">
                                {{ $match->stage }}
                            </span>
                            <span class="text-xs text-slate-500">
                                {{ \Carbon\Carbon::parse($match->match_date)->format('d/m/Y · H:i') }}
                            </span>
                        </div>

                        <h3 class="text-lg font-semibold text-slate-900 leading-snug">
                            {{ $match->home_team }} <span class="text-slate-400 font-normal">vs</span> {{ $match->away_team }}
                        </h3>

                        <p class="mt-2 text-xs text-slate-600">
                            {{ $match->stadium->name }} · <span class="font-medium text-slate-800">{{ $match->stadium->city }}</span>
                        </p>

                        <div class="mt-3 flex flex-wrap gap-1.5">
                            @foreach($match->matchZones as $mz)
                                <span class="text-[11px] px-2 py-0.5 rounded-md bg-slate-50 border border-slate-200 text-slate-600">
                                    {{ $mz->zone->name }}
                                </span>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            @if($minPrice !== null)
                                <span class="block text-[11px] text-slate-500">À partir de</span>
                                <span class="text-sm font-semibold text-slate-900">{{ number_format((float) $minPrice, 0, ',', ' ') }} MAD</span>
                            @else
                                <span class="text-xs text-slate-400">Tarifs indisponibles</span>
                            @endif
                        </div>

                        <div class="text-right">
                            <a href="{{ route('matches.show', $match) }}"
                               class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-medium transition {{ $totalSeats > 0 ? 'bg-slate-900 text-white hover:bg-slate-800' : 'bg-slate-100 text-slate-500' }}">
                                {{ $totalSeats > 0 ? 'Choisir ma zone' : 'Complet' }}
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Empty State --}}
        <div id="no-matches-state"
             class="{{ $matches->isEmpty() ? '' : 'hidden' }} bg-white rounded-2xl border border-dashed border-slate-300 p-12 text-center">
            <p class="text-base font-semibold text-slate-900">Aucun match trouvé</p>
            <p class="mt-1 text-sm text-slate-500">Essayez de modifier votre recherche, la ville ou la phase sélectionnée.</p>
        </div>
    </section>
@endsection