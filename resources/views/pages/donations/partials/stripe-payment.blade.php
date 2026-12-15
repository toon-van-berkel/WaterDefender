<section
    wire:key="stripe-payment-{{ $setup ? 'setup' : 'donation' }}"
    x-data="stripeCheckout(@js(config('services.stripe.key')), @js($setup))"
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

    @if ($setup)
        <p class="donation-widget__muted">Your new bank account will be used for future monthly donations after you authorize the SEPA Direct Debit mandate.</p>
    @else
        <p class="donation-widget__muted">By donating, you agree to the <a class="auth-link" href="{{ route('donation-terms') }}" wire:navigate>Donation Terms</a>.</p>
    @endif

    <div class="donation-widget__actions">
        @if ($setup)
            <x-button variant="alt" wire:click="closePaymentDetails" x-bind:disabled="submitting">
                Return to donations
            </x-button>
        @else
            <x-button variant="alt" wire:click="previousStep" x-bind:disabled="submitting"> Back </x-button>
        @endif

        <x-button variant="cta" x-on:click="confirm()" x-bind:disabled="!ready || submitting">
            <span x-show="!submitting">{{ $setup ? 'Save payment details' : 'Donate' }}</span>
            <span x-show="submitting">Processing...</span>
        </x-button>
    </div>
</section>
