<section
    class="multi-step__slide"
    wire:key="donation-step-amount"
    x-data
    aria-labelledby="donation-step-title"
    aria-hidden="{{ $step === 1 ? 'false' : 'true' }}"
    @if ($step !== 1) inert @endif
>
    <h2 id="donation-step-title" tabindex="-1">Choose your donation</h2>
    <fieldset class="donation-widget__field">
        <legend class="sr-only">Donation frequency</legend>
        <x-forms.segmented-control
            name="frequency"
            legend="Donation frequency"
            :options="['one_time' => 'One-time', 'monthly' => 'Monthly']"
            wire:model.live.debounce.500ms="amountForm.frequency"
        />
    </fieldset>
    <div class="donation-widget__presets">
        @foreach ([10, 25, 50] as $option)
            <x-tooltip
                :id="'donation-preset-' . $option . '-tooltip'"
                :text="
                    'Equivalent to approximately ' .
        number_format(\App\Support\DonationImpact::bottlesForEuros($option)) .
        ' plastic bottles removed from the ocean.'
                "
            >
                <x-button
                    variant="alt"
                    x-on:click="$wire.$set('amountForm.amount', {{ $option }}, false)"
                    x-bind:aria-pressed="$wire.amountForm.amount == {{ $option }}"
                    x-bind:class="{ 'donation-widget__preset--selected': $wire.amountForm.amount == {{ $option }} }"
                    :aria-describedby="'donation-preset-' . $option . '-tooltip'"
                >
                    €{{ $option }}
                </x-button>
            </x-tooltip>
        @endforeach
    </div>
    <x-forms.amount-input
        id="amount"
        label="Donation amount"
        wire:model.live.debounce.750ms="amountForm.amount"
        :min="\App\Services\StripeCheckoutService::MINIMUM_AMOUNT / 100"
        aria-invalid="{{ $errors->has('amountForm.amount') ? 'true' : 'false' }}"
        :aria-describedby="$errors->has('amountForm.amount') ? 'amount-error' : null"
        required
    >
        <x-slot:currency>
            <x-dropdown
                name="amountForm.currency"
                label="Currency"
                :options="['EUR' => 'EUR']"
                wire:model.live.debounce.500ms="amountForm.currency"
            />
        </x-slot:currency>
        @error('amountForm.amount')
            <p id="amount-error" class="form-error" role="alert">{{ $message }}</p>
        @enderror
    </x-forms.amount-input>
    <x-button variant="cta" :full-width="true" wire:click="nextStep">Continue</x-button>
</section>
