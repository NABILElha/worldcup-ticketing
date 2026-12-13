@extends('layouts.spectator')

@section('title', 'Pass numérique')

@section('content')
    @php
        $match = $ticket->matchZone?->sportMatch;
        $zone = $ticket->matchZone?->zone;
        $statusBadge = match($ticket->status) {
            'valid' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
            'used' => 'bg-slate-100 text-slate-700 border-slate-200',
            default => 'bg-rose-50 text-rose-700 border-rose-200',
        };
        $statusLabel = match($ticket->status) {
            'valid' => 'Valide',
            'used' => 'Utilisé',
            default => 'Annulé',
        };
    @endphp

    <div class="max-w-lg mx-auto">
        <div class="mb-5 flex items-center justify-between print:hidden">
            <a href="{{ route('tickets.index') }}" class="text-xs font-medium text-slate-600 hover:text-slate-900">
                ← Retour à mes billets
            </a>
            <button type="button"
                    onclick="window.print()"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-medium bg-slate-900 text-white hover:bg-slate-800 transition">
                Télécharger / Imprimer
            </button>
        </div>

        {{-- Digital Pass Card --}}
        <article class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden print:shadow-none print:border-slate-300">
            <div class="bg-slate-900 text-white px-6 py-5 flex items-center justify-between">
                <div>
                    <p class="text-[11px] uppercase tracking-widest text-slate-400">Coupe du Monde 2030 · Maroc</p>
                    <p class="text-sm font-semibold mt-0.5">Pass Spectateur Officiel</p>
                </div>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border {{ $statusBadge }}">
                    {{ $statusLabel }}
                </span>
            </div>

            <div class="p-6 sm:p-7">
                @if($match)
                    <p class="text-xs font-medium text-emerald-700 mb-1">{{ $match->stage }}</p>
                    <h1 class="text-2xl font-semibold text-slate-900 leading-tight">
                        {{ $match->home_team }} <span class="text-slate-400 font-normal">vs</span> {{ $match->away_team }}
                    </h1>

                    <div class="mt-5 grid grid-cols-2 gap-4 text-sm border-y border-slate-100 py-4">
                        <div>
                            <span class="block text-[11px] text-slate-500">Date & Heure</span>
                            <span class="font-medium text-slate-900">{{ \Carbon\Carbon::parse($match->match_date)->format('d/m/Y · H:i') }}</span>
                        </div>
                        <div>
                            <span class="block text-[11px] text-slate-500">Zone / Catégorie</span>
                            <span class="font-medium text-slate-900">{{ $zone->name ?? '—' }}</span>
                        </div>
                        <div class="col-span-2">
                            <span class="block text-[11px] text-slate-500">Stade</span>
                            <span class="font-medium text-slate-900">{{ $match->stadium->name }} — {{ $match->stadium->city }}</span>
                        </div>
                    </div>
                @endif

                <div class="mt-4 grid grid-cols-2 gap-4 text-xs">
                    <div>
                        <span class="block text-slate-500">Titulaire</span>
                        <span class="font-medium text-slate-900">{{ auth()->user()->name }}</span>
                    </div>
                    <div>
                        <span class="block text-slate-500">Référence commande</span>
                        <span class="font-mono font-medium text-slate-900">{{ $ticket->order->payment_ref }}</span>
                    </div>
                </div>

                {{-- Server-Generated SVG QR Code --}}
                <div class="mt-7 pt-6 border-t border-dashed border-slate-300 flex flex-col items-center">
                    <div class="p-4 bg-white rounded-2xl border border-slate-200">
                        {!! $qrCode !!}
                    </div>
                    <p class="mt-3 text-[11px] font-mono text-slate-500 break-all text-center">
                        {{ $ticket->qr_token }}
                    </p>
                    @if($ticket->scanned_at)
                        <p class="mt-2 text-xs text-slate-500">
                            Scanné le {{ \Carbon\Carbon::parse($ticket->scanned_at)->format('d/m/Y à H:i') }}
                        </p>
                    @endif
                </div>
            </div>
        </article>
    </div>
@endsection