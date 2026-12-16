<section
    class="multi-step__slide"
    wire:key="donation-step-payment"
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
    @if ($step === 3)
        @include('pages.donations.partials.stripe-payment', ['setup' => false])
    @endif
</section>
