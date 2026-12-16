<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\PendingCheckout;
use App\Services\DonationReceiptService;
use App\Services\Donations\DonationDraftService;
use App\Services\Stripe\StripePaymentService;
use App\Services\StripeDonationService;
use App\Services\StripeRecurringDonationService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Throwable;

class DonationResultController extends Controller
{
    public function __invoke(Request $request, DonationDraftService $drafts, StripeDonationService $payments, StripePaymentService $stripe, StripeRecurringDonationService $recurring): Response
    {
        $sessionId = $request->query('session_id');

        abort_unless(is_string($sessionId) && $drafts->canViewResult($sessionId), 404);

        $checkout = PendingCheckout::query()
            ->where('stripe_checkout_session_id', $sessionId)
            ->where('user_id', auth()->user()?->getAuthIdentifier())
            ->firstOrFail();

        $unavailable = false;

        if ($checkout->status !== 'paid' || $checkout->completed_at === null) {
            try {
                // The webhook may not have arrived yet; verify through the existing payment service.
                if ($checkout->frequency === 'monthly') {
                    $recurring->processCheckoutSession($sessionId, recoverPayment: true);
                } else {
                    $payments->process($sessionId);
                }
            } catch (Throwable $exception) {
                report($exception);
                $unavailable = true;
            }

            $checkout->refresh();
        }

        $paid = $checkout->status === 'paid' && $checkout->completed_at !== null;

        if ($paid) {
            $drafts->clearCompleted($sessionId);

            // A new donation is allowed after this browser has viewed the paid result.
            PendingCheckout::query()->whereKey($checkout->id)
                ->where('checkout_scope', $drafts->checkoutScope())
                ->where('status', 'paid')
                ->whereNotNull('completed_at')
                ->update(['checkout_scope' => null]);
        }

        $recovery = ['resumeUrl' => null, 'canRetry' => false];

        if (! $paid && ! $unavailable && $checkout->frequency !== 'monthly' && in_array($checkout->status, ['pending', 'failed', 'expired'], true)) {
            try {
                $recovery = $stripe->recoveryOptions($checkout, $sessionId);
            } catch (Throwable $exception) {
                report($exception);
                $unavailable = true;
            }
        }

        $confirmationSent = false;
        $receiptDonation = null;

        if ($paid && ($checkout->frequency !== 'monthly' || $checkout->recurring_donation_id !== null)) {
            $donation = Donation::query()
                ->where('user_id', $checkout->user_id)
                ->when($checkout->frequency === 'monthly',
                    fn ($query) => $query->where('recurring_donation_id', $checkout->recurring_donation_id)->oldest(),
                    fn ($query) => $query->where('stripe_checkout_session_id', $sessionId))
                ->first();

            $confirmationSent = $donation?->confirmation_sent_at !== null;
            if ($donation !== null && $request->user()?->can('view', $donation)
                && app(DonationReceiptService::class)->canGenerate($donation)) {
                $receiptDonation = $donation;
            }
        }

        return response()->view('pages.donations.result', [
            'title' => 'Donation result',
            'status' => $paid ? 'paid' : ($unavailable || $checkout->status === 'paid' ? 'unavailable' : $checkout->status),
            'amountInCents' => $checkout->amount_in_cents,
            'frequency' => $checkout->frequency,
            'confirmationSent' => $confirmationSent,
            'receiptDonation' => $receiptDonation,
            ...$recovery,
        ])->header('Cache-Control', 'no-store, private')
            ->header('Referrer-Policy', 'no-referrer');
    }
}
