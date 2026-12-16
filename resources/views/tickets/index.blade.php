@extends('layouts.spectator')

@section('title', 'Mes billets')

@section('content')
    <section class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight text-slate-900">Mes billets</h1>
            <p class="mt-1 text-sm text-slate-600">Retrouvez l'historique de vos commandes et accédez à vos pass numériques QR code.</p>
        </div>
        <a href="{{ route('matches.index') }}"
           class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-medium bg-slate-900 text-white hover:bg-slate-800 transition">
            Réserver un autre match
        </a>
    </section>

    @forelse($orders as $order)
        <section class="bg-white rounded-2xl border border-slate-200 mb-6 overflow-hidden shadow-sm">
            <div class="px-5 py-4 bg-slate-50 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-x-6 gap-y-1 text-xs">
                    <div>
                        <span class="text-slate-500">Référence :</span>
                        <span class="font-mono font-semibold text-slate-900">{{ $order->payment_ref }}</span>
                    </div>
                    <div>
                        <span class="text-slate-500">Total :</span>
                        <span class="font-semibold text-slate-900">{{ number_format((float) $order->total_amount, 2, ',', ' ') }} MAD</span>
                    </div>
                    <div>
                        <span class="text-slate-500">Date :</span>
                        <span class="text-slate-700">{{ $order->created_at?->format('d/m/Y H:i') }}</span>
                    </div>
                </div>

                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium {{ $order->payment_status === 'paid' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-amber-50 text-amber-800 border border-amber-200' }}">
                    {{ $order->payment_status === 'paid' ? 'Payée' : ucfirst($order->payment_status) }}
                </span>
            </div>

            <div class="divide-y divide-slate-100">
                @foreach($order->tickets as $ticket)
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
                    <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium border {{ $statusBadge }}">
                                    {{ $statusLabel }}
                                </span>
                                <span class="text-xs font-medium text-slate-600">{{ $zone->name ?? 'Zone' }}</span>
                            </div>

                            @if($match)
                                <h2 class="text-base font-semibold text-slate-900">
                                    {{ $match->home_team }} vs {{ $match->away_team }}
                                </h2>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    {{ \Carbon\Carbon::parse($match->match_date)->format('d/m/Y à H:i') }} · {{ $match->stadium->name }} ({{ $match->stadium->city }})
                                </p>
                            @endif

                            <p class="text-[11px] font-mono text-slate-400 mt-1.5">
                                ID : {{ $ticket->qr_token }}
                            </p>
                        </div>

                        <a href="{{ route('tickets.show', $ticket) }}"
                           class="inline-flex items-center justify-center px-4 py-2 rounded-xl text-xs font-medium border border-slate-300 text-slate-900 hover:bg-slate-900 hover:text-white hover:border-slate-900 transition shrink-0">
                            Afficher le QR Code
                        </a>
                    </div>
                @endforeach
            </div>
        </section>
    @empty
        <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-12 text-center">
            <p class="text-base font-semibold text-slate-900">Vous n'avez aucun billet pour le moment</p>
            <p class="mt-1 text-sm text-slate-500">Parcourez le catalogue des matchs pour effectuer votre première réservation.</p>
            <a href="{{ route('matches.index') }}"
               class="mt-5 inline-flex items-center px-4 py-2.5 rounded-xl text-xs font-medium bg-slate-900 text-white hover:bg-slate-800 transition">
                Voir les matchs disponibles
            </a>
        </div>
    @endforelse
@endsection