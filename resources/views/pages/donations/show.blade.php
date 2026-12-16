@if ($retryingDonation !== null)
    <div>
        @include('pages.donations.partials.retry',
            ['retryCheckout' => $subscriptions->firstWhere('id', $retryingDonation)?->pendingCheckout])
    </div>
@else
    <div class="donation-management">
        <section class="donation-management__content">
            <x-donations.donation-header />

            @if ($paymentDetailsMessage)
                <p role="status">{{ $paymentDetailsMessage }}</p>
            @endif

            @if ($paymentDetailsFor !== null)
                <section class="donation-management__section">
                    <h2>Update payment details</h2>
                    @if ($donationActionError)
                        <p role="alert" class="form-error">{{ $donationActionError }}</p>
                    @endif
                    <p>Account holder: {{ auth()->user()->name }} · {{ auth()->user()->email }}</p>
                    <x-sepa-authorisation
                        consent-model="paymentDetailsConsent"
                        label="I confirm these details are correct and authorise future monthly SEPA Direct Debits."
                    />
                    @if ($paymentDetailsConsent)
                        @include('pages.donations.partials.stripe-payment', ['setup' => true])
                    @else
                        <x-button variant="alt" wire:click="closePaymentDetails">Return to donations</x-button>
                    @endif
                </section>
            @else
                <x-donations.active-donation
                    :subscriptions="$subscriptions"
                    :active-count="$activeCount"
                    :monthly-amount="$monthlyAmount"
                    :historical-count="$historicalCount"
                    :show-historical="$showHistorical"
                    :changing-donation="$changingDonation"
                    :stopping-donation="$stoppingDonation"
                    :pausing-donation="$pausingDonation"
                    :donation-action-error="$donationActionError"
                />

                <x-donations.donation-history :donations="$donations" />
            @endif
        </section>
    </div>
@endif
