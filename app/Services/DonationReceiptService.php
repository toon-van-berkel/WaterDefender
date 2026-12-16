<?php

namespace App\Services;

use App\Models\Donation;
use Barryvdh\DomPDF\Facade\Pdf as PdfFacade;
use Barryvdh\DomPDF\PDF;
use DomainException;
use Illuminate\Support\Facades\File;

class DonationReceiptService
{
    public function generate(Donation $donation): PDF
    {
        if (! $this->canGenerate($donation)) {
            throw new DomainException('A receipt requires a recorded Stripe payment.');
        }

        return PdfFacade::loadView('pdf.donation-receipt', [
            'donation' => $donation,
            'donorName' => trim(
                $donation->donor_first_name.' '.
                $donation->donor_last_name
            ),
            'isMonthly' => $donation->type === 'monthly',
            'logo' => 'data:image/png;base64,'.base64_encode(File::get(public_path('images/email/logo.png'))),
            'paymentStatus' => $donation->paymentStatusLabel(),
        ])->setPaper('a4');
    }

    public function filename(Donation $donation): string
    {
        return "waterdefender-donation-{$donation->id}.pdf";
    }

    public function canGenerate(Donation $donation): bool
    {
        return $donation->exists
            && ! $donation->trashed()
            && (float) $donation->amount > 0
            && (
                filled($donation->stripe_payment_intent_id)
                || filled($donation->stripe_invoice_payment_id)
            );
    }
}
