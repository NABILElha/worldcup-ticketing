<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation de commande</title>
</head>
<body style="margin:0; padding:0; background-color:#f8fafc; font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color:#0f172a;">
    <table width="100%" cellpadding="0" cellspacing="0" style="padding:32px 16px;">
        <tr>
            <td align="center">
                <table width="100%" cellpadding="0" cellspacing="0" style="max-width:600px; background-color:#ffffff; border:1px solid #e2e8f0; border-radius:12px; overflow:hidden;">
                    <tr>
                        <td style="background-color:#0f172a; padding:24px 32px; color:#ffffff;">
                            <p style="margin:0; font-size:12px; letter-spacing:0.08em; text-transform:uppercase; color:#94a3b8;">Coupe du Monde 2030 · Maroc</p>
                            <h1 style="margin:6px 0 0; font-size:20px; font-weight:600;">Confirmation de vos billets</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px;">
                            <p style="margin:0 0 16px; font-size:15px; line-height:1.6;">
                                Bonjour <strong>{{ $order->user->name }}</strong>,
                            </p>
                            <p style="margin:0 0 24px; font-size:15px; line-height:1.6; color:#475569;">
                                Votre réservation a bien été confirmée. Voici le récapitulatif de votre commande :
                            </p>

                            <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; margin-bottom:24px;">
                                <tr>
                                    <td style="padding:16px 20px;">
                                        <p style="margin:0 0 6px; font-size:13px; color:#64748b;">Référence de commande</p>
                                        <p style="margin:0; font-size:16px; font-weight:700; font-family:monospace;">{{ $order->payment_ref }}</p>
                                    </td>
                                    <td align="right" style="padding:16px 20px;">
                                        <p style="margin:0 0 6px; font-size:13px; color:#64748b;">Montant total</p>
                                        <p style="margin:0; font-size:16px; font-weight:700; color:#059669;">{{ number_format((float) $order->total_amount, 2, ',', ' ') }} MAD</p>
                                    </td>
                                </tr>
                            </table>

                            @php
                                $firstTicket = $order->tickets->first();
                                $match = $firstTicket?->matchZone?->sportMatch;
                                $zone = $firstTicket?->matchZone?->zone;
                            @endphp

                            @if($match)
                                <h2 style="margin:0 0 12px; font-size:15px; font-weight:600;">Détails du match</h2>
                                <p style="margin:0 0 6px; font-size:15px; font-weight:600;">
                                    {{ $match->home_team }} vs {{ $match->away_team }}
                                </p>
                                <p style="margin:0 0 4px; font-size:14px; color:#475569;">
                                    Phase : {{ $match->stage }}
                                </p>
                                <p style="margin:0 0 4px; font-size:14px; color:#475569;">
                                    Date : {{ \Carbon\Carbon::parse($match->match_date)->format('d/m/Y à H:i') }}
                                </p>
                                <p style="margin:0 0 20px; font-size:14px; color:#475569;">
                                    Stade : {{ $match->stadium->name }} — {{ $match->stadium->city }} ({{ $zone->name ?? 'Zone' }})
                                </p>
                            @endif

                            <h2 style="margin:0 0 12px; font-size:15px; font-weight:600;">Vos billets ({{ $order->tickets->count() }})</h2>
                            <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse; margin-bottom:24px;">
                                @foreach($order->tickets as $index => $ticket)
                                    <tr>
                                        <td style="padding:10px 12px; border:1px solid #e2e8f0; font-size:13px;">
                                            <strong>Billet #{{ $index + 1 }}</strong><br>
                                            <span style="font-family:monospace; color:#64748b; font-size:12px;">{{ $ticket->qr_token }}</span>
                                        </td>
                                        <td align="right" style="padding:10px 12px; border:1px solid #e2e8f0; font-size:13px;">
                                            <a href="{{ route('tickets.show', $ticket) }}" style="color:#0f172a; font-weight:600; text-decoration:underline;">
                                                Voir le QR Code
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </table>

                            <p style="margin:0; font-size:13px; color:#64748b; line-height:1.5;">
                                Présentez le QR code de chaque billet (imprimé ou sur mobile) à l'entrée du stade.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>