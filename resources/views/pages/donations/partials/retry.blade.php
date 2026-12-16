<section class="donation-retry" aria-labelledby="retry-title">
    <a class="donation-retry__back auth-link" href="{{ route('dashboard.donations') }}" wire:navigate
        >← Back to donations</a
    >

    <h1 id="retry-title">Complete your donation</h1>

    @if ($retryCheckout)
        <p class="donation-retry__amount">
            <strong>€{{ number_format($retryCheckout->amount_in_cents / 100, 2) }}</strong> <span>/ month</span>
        </p>
        <p>Confirm your bank account with iDEAL. Future donations will be collected automatically.</p>

        <div class="donation-retry__confirmation" x-data="stripeDonationRetry(@js(config('services.stripe.key')))">
            @include('pages.donations.partials.payment-names')
            <x-sepa-authorisation
                consent-model="retryConsent"
                :amount="$retryCheckout->amount_in_cents / 100"
                disclosure-label="SEPA Direct Debit mandate and terms"
            />
            <div wire:ignore x-ref="payment"></div>
            @if ($donationActionError)
                <p role="alert" class="form-error">{{ $donationActionError }}</p>
            @endif
            <x-button variant="cta" :full-width="true" :disabled="!$retryConsent" x-on:click="confirm()">
                <span x-text="submitting ? 'Processing...' : paymentReady ? 'Confirm payment' : 'Continue with iDEAL →'"
                    >Continue with iDEAL →</span
                >
            </x-button>
            <p x-show="error" x-text="error" role="alert" class="form-error"></p>
            <p class="donation-retry__security">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false">
                    <rect x="5" y="10" width="14" height="11" rx="2" />
                    <path d="M8 10V7a4 4 0 0 1 8 0v3" />
                </svg>
                Secure payment powered by Stripe
            </p>
        </div>
    @else
        <p role="alert">This checkout is no longer available.</p>
    @endif
</section>
