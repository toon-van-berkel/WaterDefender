<section
    class="multi-step__slide"
    aria-labelledby="details-step-title"
    aria-hidden="{{ $step === 2 ? 'false' : 'true' }}"
    @if ($step !== 2) inert @endif
>
    <h2 id="details-step-title" tabindex="-1">Your details</h2>
    <fieldset class="donation-widget__field">
        <legend class="sr-only">Donor type</legend>
        <x-forms.segmented-control
            name="donor_type"
            legend="Donor type"
            :options="['personal' => 'Personal', 'business' => 'Business']"
            wire:model.live.debounce.500ms="donorType"
        />
    </fieldset>
    <div
        class="donation-widget__business-field-viewport"
        x-bind:class="{
            'donation-widget__business-field-viewport--expanded': $wire.donorType === 'business',
        }"
        x-bind:aria-hidden="($wire.donorType !== 'business').toString()"
        x-bind:inert="$wire.donorType !== 'business'"
    >
        <div class="donation-widget__business-field">
            <div class="donation-widget__field">
                <label for="companyName">Company name</label
                ><input
                    id="companyName"
                    class="form-control"
                    wire:model.live.debounce.750ms="companyName"
                    type="text"
                    autocomplete="organization"
                    @if ($donorType === 'business') required @endif
                />
            </div>
        </div>
    </div>
    <div class="donation-widget__pair">
        <div class="donation-widget__field">
            <label for="firstName">First name</label
            ><input
                id="firstName"
                class="form-control"
                wire:model.live.debounce.750ms="firstName"
                type="text"
                autocomplete="given-name"
                required
                aria-invalid="{{ $errors->has('firstName') ? 'true' : 'false' }}"
            />
            @error('firstName')
                <p class="form-error" role="alert">{{ $message }}</p>
            @enderror
        </div>
        <div class="donation-widget__field">
            <label for="lastName">Last name</label
            ><input
                id="lastName"
                class="form-control"
                wire:model.live.debounce.750ms="lastName"
                type="text"
                autocomplete="family-name"
                required
                aria-invalid="{{ $errors->has('lastName') ? 'true' : 'false' }}"
            />
            @error('lastName')
                <p class="form-error" role="alert">{{ $message }}</p>
            @enderror
        </div>
    </div>
    <div class="donation-widget__field">
        <label for="email">Email address</label
        ><input
            id="email"
            class="form-control"
            wire:model.live.debounce.750ms="email"
            type="email"
            autocomplete="email"
            @if ($authenticated) readonly @endif
            required
            aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
        />
        @error('email')
            <p class="form-error" role="alert">{{ $message }}</p>
        @enderror
    </div>
    <div class="donation-widget__field">
        <label for="country">Country</label
        ><x-dropdown
            name="country"
            label="Country"
            placeholder="Select your country"
            :options="['NL' => 'Netherlands']"
            wire:model.live.debounce.500ms="country"
            required
        />
        @error('country')
            <p class="form-error" role="alert">{{ $message }}</p>
        @enderror
    </div>
    @include('pages.donations.partials.optional-details')
    <div class="donation-widget__actions">
        <button type="button" class="alt-button" wire:click="previousStep">Back</button
        ><button type="button" class="cta-button" wire:click="nextStep">Continue</button>
    </div>
</section>
