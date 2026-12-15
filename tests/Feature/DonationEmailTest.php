<?php

use App\Mail\DonationAdjustmentNotice;
use App\Mail\DonationConfirmation;
use App\Mail\RecurringDonationUpdate;
use App\Models\Donation;
use App\Models\RecurringDonation;
use Illuminate\Mail\Markdown;

it('renders receipts using the recorded donation details', function (string $type, string $method, string $typeLabel, string $methodLabel) {
    $donation = (new Donation)->forceFill([
        'id' => 42,
        'type' => $type,
        'payment_method' => $method,
        'amount' => '5.00',
        'created_at' => now(),
    ]);

    $html = (new DonationConfirmation($donation, 'Test Supporter'))->render();
    $text = (string) app(Markdown::class)->renderText('emails.donations.confirmation', [
        'donation' => $donation,
        'donorName' => 'Test Supporter',
    ]);

    expect($html)->toContain($typeLabel, $methodLabel, '5.00', '#42')
        ->and($text)->toContain($typeLabel, $methodLabel, '5.00', '#42');
})->with([
    ['one_time', 'ideal', 'One-time', 'iDEAL'],
    ['monthly', 'ideal', 'Monthly', 'iDEAL'],
    ['monthly', 'sepa_debit', 'Monthly', 'SEPA Direct Debit'],
]);

it('renders lifecycle and refund notices with their respective amounts', function () {
    $recurring = (new RecurringDonation)->forceFill(['amount' => '12.00']);
    $donation = (new Donation)->forceFill(['amount' => '25.00']);

    expect((new RecurringDonationUpdate($recurring, 'Collection is paused.', 'Donation paused'))->render())
        ->toContain('Donation paused', 'Collection is paused.', '12.00')
        ->and((new DonationAdjustmentNotice($donation, 'A refund of €5.00 was issued.', 'Refund issued'))->render())
        ->toContain('Refund issued', '5.00', '25.00');
});
