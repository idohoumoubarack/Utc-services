<?php

namespace App\Mail;

use App\Models\IncubationApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ApplicationStatusChangedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public IncubationApplication $application
    ) {}

    public function envelope(): Envelope
    {
        $subject = match($this->application->status_admin) {
            'accepted' => '🎉 Félicitations ! Votre candidature UTC-SHINE est acceptée',
            'rejected' => '📋 Retour sur votre candidature UTC-SHINE',
            'interview' => '📅 Entretien planifié - UTC-SHINE',
            default => '📬 Mise à jour de votre candidature UTC-SHINE',
        };

        return new Envelope(subject: $subject . ' [' . $this->application->reference . ']');
    }

    public function content(): Content
    {
        return new Content(markdown: 'emails.shine-application-status');
    }
}
