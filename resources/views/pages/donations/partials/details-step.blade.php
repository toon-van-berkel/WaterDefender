<section
    class="multi-step__slide"
    wire:key="donation-step-details"
    aria-labelledby="details-step-title"
    aria-hidden="{{ $step === 2 ? 'false' : 'true' }}"
    @if ($step !== 2) inert @endif
>
    <h2 id="details-step-title" tabindex="-1">Your details</h2>
    @if ($authenticated)
        <p>Review your details for this donation. Changes will not update your profile unless you choose to save them.</p>
    @endif
    <fieldset class="donation-widget__field">
        <legend class="sr-only">Donor type</legend>
        <x-forms.segmented-control
            name="donor_type"
            legend="Donor type"
            :options="['personal' => 'Personal', 'business' => 'Business']"
            wire:model.live.debounce.500ms="donor.donorType"
        />
    </fieldset>
    <div
        class="donation-widget__business-field-viewport"
        x-bind:class="{
            'donation-widget__business-field-viewport--expanded': $wire.donor.donorType === 'business',
        }"
        x-bind:aria-hidden="($wire.donor.donorType !== 'business').toString()"
        x-bind:inert="$wire.donor.donorType !== 'business'"
    >
        <div class="donation-widget__business-field">
            <div class="donation-widget__field">
                <label for="companyName">Company name</label
                ><input
                    id="companyName"
                    class="form-control"
                    wire:model.live.debounce.750ms="donor.companyName"
                    type="text"
                    autocomplete="organization"
                    @if ($donor->donorType === 'business') required @endif
                    aria-invalid="{{ $errors->has('donor.companyName') ? 'true' : 'false' }}"
                    @if ($errors->has('donor.companyName')) aria-describedby="companyName-error" @endif
                />
                @error('donor.companyName')
                    <p id="companyName-error" class="form-error" role="alert">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>
    <div class="donation-widget__pair">
        <div class="donation-widget__field">
            <label for="firstName">First name</label
            ><input
                id="firstName"
                class="form-control"
                wire:model.live.debounce.750ms="donor.firstName"
                type="text"
                autocomplete="given-name"
                required
                maxlength="100"
                aria-invalid="{{ $errors->has('donor.firstName') ? 'true' : 'false' }}"
                @if ($errors->has('donor.firstName')) aria-describedby="firstName-error" @endif
            />
            @error('donor.firstName')
                <p id="firstName-error" class="form-error" role="alert">{{ $message }}</p>
            @enderror
        </div>
        <div class="donation-widget__field">
            <label for="lastName">Last name</label
            ><input
                id="lastName"
                class="form-control"
                wire:model.live.debounce.750ms="donor.lastName"
                type="text"
                autocomplete="family-name"
                required
                maxlength="100"
                aria-invalid="{{ $errors->has('donor.lastName') ? 'true' : 'false' }}"
                @if ($errors->has('donor.lastName')) aria-describedby="lastName-error" @endif
            />
            @error('donor.lastName')
                <p id="lastName-error" class="form-error" role="alert">{{ $message }}</p>
            @enderror
        </div>
    </div>
    <div class="donation-widget__pair">
        <div class="donation-widget__field">
            <label for="email">Email address</label
            ><input
                id="email"
                class="form-control"
                wire:model.live.debounce.750ms="donor.email"
                type="email"
                autocomplete="email"
                @if ($authenticated) readonly @endif
                required
                aria-invalid="{{ $errors->has('donor.email') ? 'true' : 'false' }}"
                @if ($errors->has('donor.email')) aria-describedby="email-error" @endif
            />
            @error('donor.email')
                <p id="email-error" class="form-error" role="alert">{{ $message }}</p>
            @enderror
        </div>
        <div class="donation-widget__field">
            <label for="country">Country</label
            ><x-dropdown
                id="country"
                name="donor.country"
                label="Country"
                placeholder="Select your country"
                :options="\App\Support\DonationCountries::options()"
                wire:model.live.debounce.500ms="donor.country"
                required
                :aria-invalid="$errors->has('donor.country') ? 'true' : 'false'"
                :aria-describedby="$errors->has('donor.country') ? 'country-error' : null"
            />
            @error('donor.country')
                <p id="country-error" class="form-error" role="alert">{{ $message }}</p>
            @enderror
        </div>
    </div>
    @include('pages.donations.partials.optional-details')
    <div class="donation-widget__actions">
        <x-button variant="alt" wire:click="previousStep">Back</x-button>
        <x-button variant="cta" wire:click="nextStep">Continue</x-button>
    </div>
</section>
