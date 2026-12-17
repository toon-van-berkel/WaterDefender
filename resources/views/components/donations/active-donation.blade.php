@props([
    'subscriptions',
    'activeCount',
    'monthlyAmount',
    'historicalCount',
    'showHistorical',
    'pauseAutomaticUpdates',
    'changingDonation',
    'stoppingDonation',
    'pausingDonation',
    'donationActionError' => null,
])

<section
    class="donation-management__section"
    aria-labelledby="monthly-donations-title"
    @unless ($pauseAutomaticUpdates) wire:poll.30s.visible @endunless
>
    <h2 id="monthly-donations-title">Monthly donations</h2>

    <div>
        <x-button
            variant="alt"
            size="sm"
            wire:click="$toggle('pauseAutomaticUpdates')"
            :aria-pressed="$pauseAutomaticUpdates ? 'true' : 'false'"
        >
            Pause automatic updates
        </x-button>
    </div>

    @if ($activeCount >= 2)
        <p class="donation-management__summary">
            Combined active monthly donations
            <strong>€{{ number_format($monthlyAmount, 2) }}</strong>
        </p>
    @endif

    @if ($historicalCount > 0)
        <div>
            <x-button
                variant="alt"
                size="sm"
                wire:click="$toggle('showHistorical')"
                :aria-expanded="$showHistorical ? 'true' : 'false'"
                aria-controls="monthly-subscriptions"
            >
                {{ $showHistorical ? 'Hide' : 'Show' }} historical donations ({{ $historicalCount }})
            </x-button>
        </div>
    @endif

    <div
        class="donation-management__table donation-management__table--subscriptions"
        role="region"
        aria-label="Monthly donations"
        tabindex="0"
    >
        <table id="monthly-subscriptions">
            <thead>
                <tr>
                    <th scope="col">Amount</th>
                    <th scope="col">Status</th>
                    <th scope="col">Management</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($subscriptions->filter(fn($subscription) => $showHistorical || !$subscription->isHistorical())
                    as $subscription)
                    <tr wire:key="subscription-{{ $subscription->id }}">
                        <th scope="row">€{{ number_format((float) $subscription->amount, 2) }} / month</th>
                        <td>
                            <span
                                class="badge {{ $subscription->managementStatus() === 'active' ? 'badge--active' : '' }}"
                            >
                                {{
                                    str($subscription->managementStatus())
                                        ->replace('_', ' ')
                                        ->title()
                                }}
                            </span>
                        </td>
                        <td>
                            <div class="donation-management__actions">
                                @foreach ($subscription->managementActions() as $action)
                                    <x-button
                                        :variant="$action === 'stop' ? 'danger' : 'alt'"
                                        size="sm"
                                        :id="'subscription-' . $subscription->id . '-' . $action"
                                        wire:click="{{
match ($action) {
                                            'change' => 'changeDonation',
                                            'pause' => 'requestPause',
                                            'resume' => 'resumeDonation',
                                            'stop' => 'stopDonation',
                                            'retry' => 'retryDonation',
                                        }
}}({{ $subscription->id }})"
                                        wire:loading.attr="disabled"
                                        :aria-label="ucfirst($action) . ' monthly donation of €' . number_format((float) $subscription->amount, 2)"
                                        :aria-haspopup="in_array($action, ['resume', 'retry'], true) ? null : 'dialog'"
                                        >{{ ucfirst($action) }}</x-button
                                    >
                                @endforeach
                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="3">No monthly donations to show.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($changingDonation && ($subscription = $subscriptions->firstWhere('id', $changingDonation)))
        <x-popup
            :id="'change-subscription-' . $subscription->id"
            title="Change monthly donation"
            close-action="closeChange"
            :return-focus="'subscription-' . $subscription->id . '-change'"
            :error="$donationActionError"
            wire:key="change-modal-{{ $subscription->id }}"
        >
            <form class="popup__form" wire:submit="saveAmount({{ $subscription->id }})">
                <label class="popup__field" for="amount-{{ $subscription->id }}">
                    <span>Monthly amount (€)</span>
                    <input
                        id="amount-{{ $subscription->id }}"
                        class="form-control"
                        type="number"
                        min="1"
                        max="999999.99"
                        step="0.01"
                        required
                        autofocus
                        wire:model="amountChanges.{{ $subscription->id }}"
                        aria-invalid="{{ $errors->has('amountChanges.' . $subscription->id) ? 'true' : 'false' }}"
                    />
                </label>
                @error('amountChanges.' . $subscription->id)
                    <p role="alert" class="form-error">{{ $message }}</p>
                @enderror
                <div class="popup__actions">
                    <x-button variant="alt" wire:click="updatePaymentDetails({{ $subscription->id }})"
                        >Change payment method</x-button
                    >
                    <x-button type="submit" wire:loading.attr="disabled">Save amount</x-button>
                </div>
            </form>
        </x-popup>
    @elseif ($stoppingDonation && ($subscription = $subscriptions->firstWhere('id', $stoppingDonation)))
        <x-popup
            :id="'stop-subscription-' . $subscription->id"
            title="Stop monthly donation"
            close-action="closeStop"
            :return-focus="'subscription-' . $subscription->id . '-stop'"
            :error="$donationActionError"
            wire:key="stop-modal-{{ $subscription->id }}"
        >
            <p>Cancel immediately? A payment already submitted to your bank may still complete.</p>
            <div class="popup__actions">
                @if (in_array('pause', $subscription->managementActions(), true))
                    <x-button variant="alt" wire:click="requestPause({{ $subscription->id }})">Pause instead</x-button>
                @endif
                <x-button
                    variant="danger"
                    wire:click="cancelDonation({{ $subscription->id }})"
                    wire:loading.attr="disabled"
                    >Cancel donation</x-button
                >
                <x-button variant="alt" wire:click="closeStop">Keep donation</x-button>
            </div>
        </x-popup>
    @elseif ($pausingDonation && ($subscription = $subscriptions->firstWhere('id', $pausingDonation)))
        <x-popup
            :id="'pause-subscription-' . $subscription->id"
            title="Pause monthly donation"
            close-action="closePause"
            :return-focus="'subscription-' . $subscription->id . '-pause'"
            :error="$donationActionError"
            wire:key="pause-modal-{{ $subscription->id }}"
        >
            <p>Payment collection will pause. You can resume your donation later. Skipped payments will not be collected.</p>
            <div class="popup__actions">
                <x-button variant="alt" wire:click="closePause">Keep donation</x-button>
                <x-button wire:click="pauseDonation({{ $subscription->id }})" wire:loading.attr="disabled"
                    >Pause donation</x-button
                >
            </div>
        </x-popup>
    @elseif ($donationActionError)
        <p role="alert" class="form-error">{{ $donationActionError }}</p>
    @endif
</section>
