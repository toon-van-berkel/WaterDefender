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
        @include('pages.donations.partials.stripe-payment', ['setup' => false])
    @endif
</section>
