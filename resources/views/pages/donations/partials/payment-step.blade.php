<section
    class="multi-step__slide"
    aria-labelledby="overview-step-title"
    aria-hidden="{{ $step === 3 ? 'false' : 'true' }}"
    @if ($step !== 3) inert @endif
>
    <h2 id="overview-step-title" tabindex="-1">Overview and payment</h2>
    @include('pages.donations.partials.summary')
    @if ($authenticated)
        <p>Using your existing account information.</p>
    @else
        <p>Continuing as a guest.</p>
    @endif
    @if ($amountForm->frequency === 'monthly')
        <p class="donation-widget__muted">Monthly donations recur until cancelled. <a class="auth-link" href="{{ route('monthly-donations') }}" wire:navigate>Learn more about monthly donations</a>.</p>
    @endif
    @if ($step === 3)
        <section
            wire:key="stripe-payment"
            x-data="stripeCheckout(@js(config('services.stripe.key')))"
            class="donation-widget__payment"
            aria-labelledby="payment-title"
        >
            <h3 id="payment-title">Payment method</h3>

            <p x-show="loading" role="status">Loading payment methods...</p>

            <div wire:ignore>
                <div x-ref="payment"></div>
            </div>

            <p x-show="error" x-text="error" class="form-error" role="alert"></p>

            @error('payment')
                <p class="form-error" role="alert">{{ $message }}</p>
            @enderror

            <p class="donation-widget__muted">By donating, you agree to the <a class="auth-link" href="{{ route('donation-terms') }}" wire:navigate> Donation Terms </a>.</p>

            <div class="donation-widget__actions">
                <button type="button" class="alt-button" wire:click="previousStep" x-bind:disabled="submitting">
                    Back
                </button>

                <button type="button" class="cta-button" x-on:click="confirm()" x-bind:disabled="!ready || submitting">
                    <span x-show="!submitting">Donate</span>
                    <span x-show="submitting">Processing...</span>
                </button>
            </div>
        </section>
    @endif
</section>
