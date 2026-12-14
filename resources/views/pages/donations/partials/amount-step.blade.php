<section
    class="multi-step__slide"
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
            :options="['one_time' => 'One-time']"
            wire:model.live.debounce.500ms="frequency"
        />
    </fieldset>
    <div class="donation-widget__presets">
        @foreach ([10, 25, 50] as $option)
            <x-button
                variant="alt"
                x-on:click="$wire.$set('amount', {{ $option }}, false)"
                x-bind:aria-pressed="$wire.amount == {{ $option }}"
                x-bind:class="{ 'donation-widget__preset--selected': $wire.amount == {{ $option }} }"
            >
                €{{ $option }}
            </x-button>
        @endforeach
    </div>
    <x-forms.amount-input
        id="amount"
        label="Donation amount"
        wire:model.live.debounce.750ms="amount"
        :min="\App\Services\StripeCheckoutService::MINIMUM_AMOUNT / 100"
        aria-invalid="{{ $errors->has('amount') ? 'true' : 'false' }}"
        aria-describedby="amount-error"
        required
    >
        <x-slot:currency>
            <x-dropdown
                name="currency"
                label="Currency"
                :options="['EUR' => 'EUR']"
                wire:model.live.debounce.500ms="currency"
            />
        </x-slot:currency>
        @error('amount')
            <p id="amount-error" class="form-error" role="alert">{{ $message }}</p>
        @enderror
    </x-forms.amount-input>
    <x-button variant="cta" :full-width="true" wire:click="nextStep">Continue</x-button>
</section>
