<?php

namespace App\Mail;

use App\Models\RecurringDonation;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class RecurringDonationUpdate extends Mailable
{
    public function __construct(
        public RecurringDonation $recurringDonation,
        public string $body,
        public string $emailSubject,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->emailSubject);
    }

    public function content(): Content
    {
        return new Content(markdown: 'emails.donations.recurring-update');
    }
}
