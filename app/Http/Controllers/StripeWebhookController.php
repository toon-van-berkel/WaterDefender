<?php

namespace App\Http\Controllers;

use App\Services\StripeDonationService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Stripe\Exception\SignatureVerificationException;
use Stripe\Webhook;
use UnexpectedValueException;

class StripeWebhookController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $secret = config('services.stripe.webhook_secret');

        abort_unless(is_string($secret) && $secret !== '', 500);

        try {
            // Verify the original payload before trusting any event data.
            $event = Webhook::constructEvent(
                $request->getContent(),
                $request->header('Stripe-Signature', ''),
                $secret,
            );
        } catch (UnexpectedValueException|SignatureVerificationException) {
            return response('Invalid webhook', 400);
        }

        Log::info('Stripe webhook received', [
            'event_id' => $event->id,
            'type' => $event->type,
            'livemode' => $event->livemode,
        ]);

        if (in_array($event->type, [
            'checkout.session.completed',
            'checkout.session.async_payment_succeeded',
            'checkout.session.async_payment_failed',
            'checkout.session.expired',
        ], true)) {
            app(StripeDonationService::class)->process(
                $event->data->object->id,
            );
        }

        return response('OK', 200);
    }
}
