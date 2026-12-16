@extends('layouts.app')

@section('content')
    <x-layouts.wave-split :image="asset('images/on-the-water-sailing-new.webp')" class="wave-split--donation">
        <section class="donation-widget" aria-labelledby="donation-result-title">
            <div class="donation-widget__thank-you {{ $status === 'paid' ? 'donation-widget__thank-you--paid' : '' }}">
                <div>
                    <header class="donation-widget__header">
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
                    </header>

                    @if ($status === 'paid')
                        <p>Your payment has been received. Thank you for supporting WaterDefender.</p>
                    @elseif ($status === 'failed' || $status === 'expired')
                        <p>This checkout was not completed successfully. Your donation has not been recorded.</p>
                    @else
                        @if ($resumeUrl !== null)
                            <p>Your bank authentication is not complete. Continue your existing payment below.</p>
                        @elseif ($canRetry)
                            <p>Your payment has not been completed. You can return to the donation form.</p>
                        @else
                            <p>We have not confirmed this payment yet. Please check the status before starting another donation.</p>
                        @endif
                    @endif
                </div>

                @if ($status === 'paid')
                    <x-svg.heart class="thank-you-heart" aria-hidden="true" focusable="false" />
                @endif
            </div>

            <dl class="donation-widget__summary">
                <div>
                    <dt>Donation amount</dt>
                    <dd>€{{ number_format($amountInCents / 100, 2) }}</dd>
                </div>
            </dl>

            <div class="donation-widget__actions">
                <a class="alt-button" href="{{ route('home') }}">Home</a>
                @if ($resumeUrl !== null)
                    <a class="cta-button" href="{{ $resumeUrl }}" rel="noreferrer">Continue payment</a>
                @elseif ($canRetry)
                    <a class="cta-button" href="{{ route('donations.create') }}">Return to donation</a>
                @endif
                @if (in_array($status, ['pending', 'processing', 'unavailable'], true))
                    <a class="cta-button" href="{{ request()->fullUrl() }}">Check payment status</a>
                @endif
            </div>
        </section>
    </x-layouts.wave-split>
@endsection
