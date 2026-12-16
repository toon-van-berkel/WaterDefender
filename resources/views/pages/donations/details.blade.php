<div>
    <section class="donation-management__content">
        <header class="donation-management__header">
            <div>
                <h1>Donation {{ $donation->id }}</h1>
                <p>Details of your donation.</p>
            </div>
            <x-button variant="alt" :href="route('dashboard.donations')" wire:navigate>Back to donations</x-button>
        </header>
        @if (app(\App\Services\DonationReceiptService::class)->canGenerate($donation))
            <x-donations.download-receipt :donation="$donation" />
        @endif

        <section class="donation-management__section">
            <h2>Payment details</h2>
            <dl class="donation-widget__summary">
                <div>
                    <dt>Amount</dt>
                    <dd>€{{ number_format((float) $donation->amount, 2) }}</dd>
                </div>
                <div>
                    <dt>Type</dt>
                    <dd>{{ $donation->donationTypeLabel() }}</dd>
                </div>
                <div>
                    <dt>Date</dt>
                    <dd>{{ $donation->created_at->format('j F Y') }}</dd>
                </div>
                <div>
                    <dt>Payment method</dt>
                    <dd>{{ $donation->paymentMethodLabel() }}</dd>
                </div>
                <div>
                    <dt>Status</dt>
                    <dd>{{ $donation->paymentStatusLabel() }}</dd>
                </div>
            </dl>
        </section>

        @if (filled($donation->message))
            <section class="donation-management__section">
                <h2>Message</h2>
                <p>{{ $donation->message }}</p>
            </section>
        @endif
    </section>
</div>
