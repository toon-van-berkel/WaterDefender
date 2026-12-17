<div @class(['donation-management' => $retryingDonation === null])>
    @if ($retryingDonation !== null)
        @include('pages.donations.partials.retry',
            ['retryCheckout' => $subscriptions->firstWhere('id', $retryingDonation)?->pendingCheckout])
    @else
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
                    <p>Account email: {{ auth()->user()->email }}</p>
                    @include('pages.donations.partials.payment-names')
                    <x-sepa-authorisation
                        consent-model="paymentDetailsConsent"
                        label="I confirm these details are correct and authorise future monthly SEPA Direct Debits."
                    />
                    @if ($paymentDetailsConsent && trim($paymentFirstName) !== '' && trim($paymentLastName) !== '')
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
                    :pause-automatic-updates="$pauseAutomaticUpdates"
                    :changing-donation="$changingDonation"
                    :stopping-donation="$stoppingDonation"
                    :pausing-donation="$pausingDonation"
                    :donation-action-error="$donationActionError"
                />

                <x-donations.donation-history :donations="$donations" />
            @endif
        </section>
    @endif
</div>
