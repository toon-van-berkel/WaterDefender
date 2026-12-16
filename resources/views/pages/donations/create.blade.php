@php
    $authenticated = auth()->check();
    $stepLabels = [
        1 => 'Donation',
        2 => 'Your details',
        3 => 'Payment',
    ];
@endphp

<x-layouts.wave-split :image="asset('images/on-the-water-sailing-new.webp')" class="wave-split--donation">
    <section class="donation-widget" aria-labelledby="donation-title">
        <header class="donation-widget__header">
            <h1 id="donation-title">Donate</h1>
            <p class="form-required-note">Fields marked with <span aria-hidden="true">*</span> are required.</p>
            <x-forms.step-progress :steps="$visibleSteps" :current="$step" :labels="$stepLabels" />
        </header>
        <x-forms.multi-step>
            @include('pages.donations.partials.amount-step')

            @include('pages.donations.partials.details-step')

            @include('pages.donations.partials.payment-step')
        </x-forms.multi-step>
    </section>
</x-layouts.wave-split>
