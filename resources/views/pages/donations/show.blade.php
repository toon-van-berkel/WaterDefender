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
                @include('pages.donations.partials.stripe-payment', ['setup' => true])
            </section>
        @else
            <x-donations.active-donation
                :monthly-amount="$monthlyAmount"
                :recurring-donations="$recurringDonations"
                :donation-action-error="$donationActionError"
            />

            <x-donations.donation-history :donations="$donations" />
        @endif
    </section>
</div>
