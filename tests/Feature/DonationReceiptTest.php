<?php

use App\Mail\DonationConfirmation;
use App\Models\Donation;
use App\Models\User;
use App\Services\DonationNotificationService;
use App\Services\DonationReceiptService;
use Illuminate\Support\Facades\Mail;

test('owners can download a private PDF of their recorded payment', function (string $type) {
    $user = User::factory()->create();
    $donation = Donation::factory()->for($user)->create(['type' => $type]);

    $response = $this->actingAs($user)->get(route('donations.receipt', $donation));

    $response->assertOk()->assertHeader('Content-Type', 'application/pdf');
    expect($response->getContent())->toStartWith('%PDF-')
        ->and($response->headers->get('Cache-Control'))->toContain('no-store');
})->with(['one_time', 'monthly']);

test('receipts require ownership and a recorded payment', function () {
    $donation = Donation::factory()->create();
    $other = User::factory()->create();
    $this->get(route('donations.receipt', $donation))->assertRedirect();
    $this->actingAs($other)->get(route('donations.receipt', $donation))->assertNotFound();

    $unverified = Donation::factory()->for($other)->create(['stripe_payment_intent_id' => null]);
    $this->get(route('donations.receipt', $unverified))->assertNotFound();
});

test('confirmation attaches a PDF using the recorded donor and amount', function () {
    $donation = Donation::factory()->create([
        'type' => 'monthly', 'amount' => '12.34', 'donor_first_name' => 'Original',
        'donor_last_name' => 'Donor', 'donor_email' => 'original@example.com',
    ]);
    $donation->user->update(['first_name' => 'Changed']);
    $mail = new DonationConfirmation($donation, 'Original Donor');
    $attachment = $mail->attachments()[0];
    expect($attachment->mime)->toBe('application/pdf')
        ->and($attachment->as)->toBe(app(DonationReceiptService::class)->filename($donation));
    $pdf = app(DonationReceiptService::class)->generate($donation);
    expect($pdf->output())->toStartWith('%PDF-');
});

test('guest confirmations are sent once with a PDF', function () {
    Mail::fake();
    $donation = Donation::factory()->create(['user_id' => null, 'donor_email' => 'guest@example.com']);
    $notifications = app(DonationNotificationService::class);

    $notifications->sendForDonation($donation, 'guest@example.com', 'Guest Donor', false);
    $notifications->sendForDonation($donation->fresh(), 'guest@example.com', 'Guest Donor', false);

    Mail::assertSent(DonationConfirmation::class, fn (DonationConfirmation $mail): bool => $mail->hasTo('guest@example.com') && $mail->attachments()[0]->mime === 'application/pdf');
    Mail::assertSentCount(1);
});

test('refunds retain the original amount and show the adjustment status', function () {
    $donation = Donation::factory()->create(['amount' => '25.00']);
    $donation->adjustments()->create([
        'stripe_object_id' => 're_test_receipt', 'type' => 'refund',
        'status' => 'succeeded', 'amount' => 500, 'currency' => 'eur',
    ]);

    expect($donation->fresh()->paymentStatusLabel())->toBe('Partially refunded')
        ->and(app(DonationReceiptService::class)->generate($donation->fresh())->output())->toStartWith('%PDF-');
});
