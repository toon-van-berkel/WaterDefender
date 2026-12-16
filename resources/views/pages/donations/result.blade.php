@extends('layouts.app')

@section('content')
    <section class="donation-result" aria-labelledby="donation-result-title">
        @if ($status === 'paid')
            <div class="donation-result__success" aria-hidden="true">
                <svg class="donation-result__check" viewBox="0 0 64 64" fill="none" focusable="false">
                    <circle cx="32" cy="32" r="28" pathLength="1" />
                    <path d="M19 32l9 9 18-19" pathLength="1" />
                </svg>
                <x-svg.heart class="donation-result__heart" focusable="false" />
            </div>
        @endif

        <h1 id="donation-result-title">
            @switch ($status)
                @case ('paid')
                    Thank you for your donation!
                    @break
                @case ('processing')
                    Your payment is being processed
                    @break
                @case ('failed')
                    Your payment was unsuccessful
                    @break
                @case ('expired')
                    Your checkout has expired
                    @break
                @case ('pending')
                    Your payment is not complete
                    @break
                @default
                    Unable to verify your payment
            @endswitch
        </h1>

        @if ($status === 'paid')
            <p>Together, we can make a difference. Thank you for supporting WaterDefender and our mission to protect our waters.</p>
        @elseif ($status === 'failed' || $status === 'expired')
            <p>This checkout was not completed successfully. Your donation has not been recorded.</p>
        @elseif ($resumeUrl !== null)
            <p>Your bank authentication is not complete. Continue your existing payment below.</p>
        @elseif ($canRetry)
            <p>Your payment has not been completed. You can return to the donation form.</p>
        @else
            <p>We have not confirmed this payment yet. Please check the status before starting another donation.</p>
        @endif

        <dl class="donation-result__summary">
            <div>
                <dt>Donation amount</dt>
                <dd class="donation-result__amount">
                    €{{ number_format($amountInCents / 100, 2) }}{{ $frequency === 'monthly' ? ' / month' : '' }}
                </dd>
            </div>
            <div>
                <dt>Donation type</dt>
                <dd>{{ $frequency === 'monthly' ? 'Monthly' : 'One-time' }}</dd>
            </div>
            <div>
                <dt>Payment status</dt>
                <dd>
                    {{
                        match ($status) {
                            'paid' => 'Paid',
                            'processing' => 'Processing',
                            'pending' => 'Pending',
                            'failed' => 'Failed',
                            'expired' => 'Expired',
                            default => 'Unverified',
                        }
                    }}
                </dd>
            </div>
        </dl>

        @if ($status === 'paid' && $confirmationSent)
            <p>A confirmation email has been sent.</p>
        @endif

        <nav class="donation-result__actions" aria-label="Donation navigation">
            @if ($status === 'paid')
                @if ($receiptDonation !== null)
                    <x-donations.download-receipt :donation="$receiptDonation" />
                @endif
                @auth
                    <x-button :href="route('dashboard.donations')" variant="cta">View my donations</x-button>
                    <x-button :href="route('home')" variant="alt">Back to homepage</x-button>
                @else
                    <x-button :href="route('home')" variant="cta">Back to homepage</x-button>
                    <x-button :href="route('about')" variant="alt">Learn more about our mission</x-button>
                @endauth
            @else
                @if ($resumeUrl !== null)
                    <x-button :href="$resumeUrl" variant="cta" rel="noreferrer">Continue payment</x-button>
                @elseif ($canRetry)
                    <x-button :href="route('donations.create')" variant="cta">Return to donation</x-button>
                @elseif (in_array($status, ['pending', 'processing', 'unavailable'], true))
                    <x-button :href="request()->fullUrl()" variant="cta">Check payment status</x-button>
                @endif
                <x-button :href="route('home')" variant="alt">Back to homepage</x-button>
            @endif
        </nav>
    </section>
@endsection
