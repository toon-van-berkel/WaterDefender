<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class GuestAccountActivation extends Mailable
{
    public function __construct(
        public string $activationUrl,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Activate your WaterDefender account',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.auth.guest-activation',
        );
    }
}
