<section
    wire:key="stripe-payment-{{ $setup ? 'setup' : 'donation' }}"
    x-data="stripeCheckout(@js(config('services.stripe.key')), @js($setup), @js(!$setup && $amountForm->frequency === 'monthly'))"
    class="donation-widget__payment"
    aria-labelledby="payment-title"
>
    <h3 id="payment-title">Payment method</h3>

    @if (!$setup && $amountForm->frequency === 'monthly')
        <p x-show="!paymentStarted">iDEAL for the initial payment, then SEPA Direct Debit.</p>
    @endif

    <p x-show="loading" role="status">Loading payment methods...</p>

    <div wire:ignore>
        <div x-ref="payment"></div>
    </div>

    <p x-show="error" x-text="error" class="form-error" role="alert"></p>
    <x-button
        variant="alt"
        x-show="initializationFailed"
        x-on:click="initialize()"
        x-bind:disabled="loading{{ !$setup && $amountForm->frequency === 'monthly' ? ' || !$wire.monthlyConsent' : '' }}"
    >
        Retry loading payment
    </x-button>

    @error('payment')
        <p class="form-error" role="alert">{{ $message }}</p>
    @enderror

    @unless ($setup)
        @if ($amountForm->frequency === 'monthly')
            <p class="donation-widget__muted">Monthly donations recur until cancelled. <a class="auth-link" href="{{ route('monthly-donations') }}" wire:navigate>Learn more about monthly donations</a>.</p>
            <x-sepa-authorisation consent-model="monthlyConsent" :amount="(float) $amountForm->amount" />
            @error('monthlyConsent')
                <p class="form-error" role="alert">{{ $message }}</p>
            @enderror
        @endif
        <p class="donation-widget__muted">By donating, you agree to the <a class="auth-link" href="{{ route('donation-terms') }}" wire:navigate>Donation Terms</a>.</p>
    @endunless

    <div class="donation-widget__actions">
        @if ($setup)
            <x-button variant="alt" wire:click="closePaymentDetails" x-bind:disabled="submitting">
                Return to donations
            </x-button>
        @else
            <x-button variant="alt" wire:click="previousStep" x-bind:disabled="submitting"> Back </x-button>
        @endif

        <x-button
            variant="cta"
            x-on:click="confirm()"
            x-bind:disabled="!ready || submitting{{ !$setup && $amountForm->frequency === 'monthly' ? ' || !$wire.monthlyConsent' : '' }}"
        >
            <span x-show="!submitting">{{
                $setup
                    ? 'Save payment details'
                    : ($amountForm->frequency === 'monthly'
                        ? 'Continue with iDEAL →'
                        : 'Donate')
            }}</span>
            <span x-show="submitting">Processing...</span>
        </x-button>
    </div>
</section>
