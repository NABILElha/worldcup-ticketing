<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TicketConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public Order $order;

    public function __construct(Order $order)
    {
        $this->order = $order->loadMissing([
            'user',
            'tickets.matchZone.zone',
            'tickets.matchZone.sportMatch.stadium',
        ]);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Confirmation de vos billets — Coupe du Monde 2030 (' . $this->order->payment_ref . ')',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.ticket-confirmation',
        );
    }
}