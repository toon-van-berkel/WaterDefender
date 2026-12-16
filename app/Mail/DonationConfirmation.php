<?php

namespace App\Mail;

use App\Models\Donation;
use App\Services\DonationReceiptService;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DonationConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Donation $donation,
        public string $donorName,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Thank you for your WaterDefender donation!',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.donations.confirmation',
        );
    }

    /** @return array<int, Attachment> */
    public function attachments(): array
    {
        $receipts = app(DonationReceiptService::class);

        if (! $receipts->canGenerate($this->donation)) {
            return [];
        }

        return [Attachment::fromData(
            fn (): string => $receipts->generate($this->donation)->output(),
            $receipts->filename($this->donation),
        )->withMime('application/pdf')];
    }
}
