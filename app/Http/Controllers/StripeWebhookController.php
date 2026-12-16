<?php

namespace App\Http\Controllers;

use App\Services\Stripe\StripeCheckoutStatusService;
use App\Services\StripeDonationService;
use App\Services\StripeRecurringDonationService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Stripe\Checkout\Session;
use Stripe\Dispute;
use Stripe\Exception\SignatureVerificationException;
use Stripe\Invoice;
use Stripe\InvoicePayment;
use Stripe\Refund;
use Stripe\Subscription;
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
            $object = $event->data->object;

            if ($object instanceof Session && ($object->metadata->type ?? null) === 'payment_details_setup') {
                if ($event->type === 'checkout.session.completed') {
                    app(StripeRecurringDonationService::class)->completePaymentDetailsSetup($object->id);
                }
            } elseif ($object instanceof Session && ($object->metadata->type ?? null) === 'monthly') {
                if ($event->type === 'checkout.session.expired') {
                    app(StripeCheckoutStatusService::class)->sync($object);
                } elseif ($object->subscription !== null) {
                    app(StripeRecurringDonationService::class)->processCheckoutSession($object->id);
                } else {
                    app(StripeCheckoutStatusService::class)->sync($object);
                }
            } elseif ($object instanceof Session) {
                app(StripeDonationService::class)->process($object->id);
            }
        } elseif ($event->type === 'invoice_payment.paid') {
            if ($event->data->object instanceof InvoicePayment) {
                app(StripeRecurringDonationService::class)->recordInvoicePayment($event->data->object);
            }
        } elseif ($event->type === 'invoice.payment_failed') {
            if ($event->data->object instanceof Invoice) {
                app(StripeRecurringDonationService::class)->synchronizeInvoiceFailure($event->data->object);
            }
        } elseif (in_array($event->type, ['customer.subscription.updated', 'customer.subscription.deleted'], true)) {
            if ($event->data->object instanceof Subscription) {
                app(StripeRecurringDonationService::class)->synchronizeSubscription($event->data->object);
            }
        } elseif ($event->type === 'charge.refunded') {
            foreach ($event->data->object->refunds->data ?? [] as $refund) {
                if ($refund instanceof Refund) {
                    app(StripeDonationService::class)->synchronizeAdjustment($refund);
                }
            }
        } elseif (in_array($event->type, ['refund.created', 'refund.updated', 'refund.failed'], true)) {
            if ($event->data->object instanceof Refund) {
                app(StripeDonationService::class)->synchronizeAdjustment($event->data->object);
            }
        } elseif (str_starts_with($event->type, 'charge.dispute.') && $event->data->object instanceof Dispute) {
            app(StripeDonationService::class)->synchronizeAdjustment($event->data->object);
        }

        return response('OK', 200);
    }
}
