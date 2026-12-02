<?php

namespace App\Mail;

use App\Models\GalaTicket;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class GalaTicketConfirmedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public GalaTicket $ticket
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Votre billet LA NUIT D’OR — ' . $this->ticket->reference,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.gala-ticket-confirmed',
        );
    }
}
