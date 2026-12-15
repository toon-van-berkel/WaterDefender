@props(['monthlyAmount', 'recurringDonations', 'donationActionError' => null])

<section class="donation-management__section">
    <h2>Your Active Donations</h2>
    <p>View and manage your active donations. Keep track of your recurring contributions and manage your monthly donation amount.</p>

    <div class="card donation-management__card">
        <p><strong>Combined monthly donations</strong></p>
        <p><span class="donation-management__amount">€{{ number_format($monthlyAmount, 2) }}</span> /month</p>
    </div>

    @forelse ($recurringDonations as $donation)
        <article class="card donation-management__card" wire:key="recurring-donation-{{ $donation['id'] }}">
            <div class="donation-management__entry">
                <span class="donation-management__icon"><x-icon name="wallet" size="36" /></span>
                <div class="donation-management__details">
                    <h3>Monthly donation</h3>
                    <div class="donation-management__status-row">
                        <p><span class="donation-management__amount">€{{ number_format((float) $donation['amount'], 2) }}</span> /month</p>
                        <span
                            class="donation-management__status {{ ! $donation['canceled'] && ! $donation['paused'] && $donation['status'] === 'active' ? 'donation-management__status--active' : '' }}"
                        >
                            {{
                                $donation['canceled']
                                    ? 'Cancelled'
                                    : ($donation['paused']
                                        ? 'Paused'
                                        : str($donation['status'])->replace('_', ' ')->title())
                            }}
                        </span>
                    </div>

                    @if ($donation['manageable'])
                        <div class="donation-management__actions">
                            <label class="donation-management__field" for="amount-{{ $donation['id'] }}">
                                New monthly amount
                                <input
                                    id="amount-{{ $donation['id'] }}"
                                    class="form-control"
                                    type="number"
                                    min="1"
                                    max="999999.99"
                                    step="0.01"
                                    required
                                    wire:model="amountChanges.{{ $donation['id'] }}"
                                    aria-invalid="{{ $errors->has('amountChanges.' . $donation['id']) ? 'true' : 'false' }}"
                                />
                            </label>
                            @error('amountChanges.' . $donation['id'])
                                <p role="alert" class="form-error">{{ $message }}</p>
                            @enderror
                            <x-button
                                size="sm"
                                wire:click="saveAmount({{ $donation['id'] }})"
                                wire:loading.attr="disabled"
                                wire:target="saveAmount"
                                >Change amount</x-button
                            >
                            @if ($donation['paused'])
                                <x-button
                                    variant="alt"
                                    size="sm"
                                    wire:click="resumeDonation({{ $donation['id'] }})"
                                    wire:loading.attr="disabled"
                                    wire:target="resumeDonation"
                                    >Resume</x-button
                                >
                            @else
                                <x-button
                                    variant="alt"
                                    size="sm"
                                    wire:click="pauseDonation({{ $donation['id'] }})"
                                    wire:loading.attr="disabled"
                                    wire:target="pauseDonation"
                                    >Pause</x-button
                                >
                            @endif
                            <x-button
                                variant="alt"
                                size="sm"
                                wire:click="updatePaymentDetails({{ $donation['id'] }})"
                                wire:loading.attr="disabled"
                                wire:target="updatePaymentDetails"
                                >Update payment details</x-button
                            >
                            <x-confirmation-modal
                                title="Cancel monthly donation?"
                                message="Cancellation takes effect immediately. No future payments will be collected. A payment already submitted to your bank may still complete."
                                action="cancelDonation({{ $donation['id'] }})"
                                confirm-label="Cancel donation"
                                cancel-label="Keep donation"
                                variant="destructive"
                                size="sm"
                                >Cancel immediately</x-confirmation-modal
                            >
                        </div>
                    @endif
                </div>
            </div>
        </article>
    @empty
        <p>You do not have a monthly donation yet.</p>
    @endforelse

    @if ($donationActionError)
        <p role="alert" class="form-error">{{ $donationActionError }}</p>
    @endif
</section>
