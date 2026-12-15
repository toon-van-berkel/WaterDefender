<div class="donation-widget__optional">
    @if ($authenticated)
        <label class="donation-widget__checkbox">
            <input type="checkbox" wire:model="saveProfile" />
            <span>Save my name, country and provided addresses to my profile when I continue.</span>
        </label>
    @else
        <label class="donation-widget__checkbox"
            ><input type="checkbox" wire:model.live.debounce.500ms="donor.createAccount" /><span
                >Create an account using these details.<span class="donation-widget__muted"
                    >Receive an activation link to set your password and view your donations.</span
                ></span
            ></label
        >
    @endif
    <x-forms.collapsible-section
        title="Add billing address"
        :expanded="$billingAddressOpen"
        wire:click="$toggle('billingAddressOpen')"
    >
        <label class="donation-widget__checkbox">
            <input type="checkbox" wire:model.live="billing.sameAsResidence" />
            <span>Use my residential address as my billing address.</span>
        </label>
        @if (!$billing->sameAsResidence)
            <div class="donation-widget__optional">
                <div class="donation-widget__field">
                    <label for="address">Address</label
                    ><input
                        id="address"
                        class="form-control"
                        wire:model.live.debounce.750ms="billing.address"
                        type="text"
                        autocomplete="billing street-address"
                    />
                    @error('billing.address')
                        <p class="form-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>
                <div class="donation-widget__pair">
                    <div class="donation-widget__field">
                        <label for="postalCode">Postal code</label
                        ><input
                            id="postalCode"
                            class="form-control"
                            wire:model.live.debounce.750ms="billing.postalCode"
                            type="text"
                            autocomplete="billing postal-code"
                        />
                        @error('billing.postalCode')
                            <p class="form-error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="donation-widget__field">
                        <label for="city">City</label
                        ><input
                            id="city"
                            class="form-control"
                            wire:model.live.debounce.750ms="billing.city"
                            type="text"
                            autocomplete="billing address-level2"
                        />
                        @error('billing.city')
                            <p class="form-error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        @endif
    </x-forms.collapsible-section>
    <x-forms.collapsible-section
        title="Add residential address"
        :expanded="$residentialAddressOpen"
        wire:click="$toggle('residentialAddressOpen')"
    >
        <div class="donation-widget__optional">
            <div class="donation-widget__field">
                <label for="residentialAddress">Street address</label>
                <input
                    id="residentialAddress"
                    class="form-control"
                    type="text"
                    autocomplete="section-residential street-address"
                    wire:model.live.debounce.750ms="billing.residentialAddress"
                />
                @error('billing.residentialAddress')
                    <p class="form-error" role="alert">{{ $message }}</p>
                @enderror
            </div>
            <div class="donation-widget__pair">
                <div class="donation-widget__field">
                    <label for="residentialPostalCode">Postal code</label>
                    <input
                        id="residentialPostalCode"
                        class="form-control"
                        type="text"
                        autocomplete="section-residential postal-code"
                        wire:model.live.debounce.750ms="billing.residentialPostalCode"
                    />
                    @error('billing.residentialPostalCode')
                        <p class="form-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>
                <div class="donation-widget__field">
                    <label for="residentialCity">City</label>
                    <input
                        id="residentialCity"
                        class="form-control"
                        type="text"
                        autocomplete="section-residential address-level2"
                        wire:model.live.debounce.750ms="billing.residentialCity"
                    />
                    @error('billing.residentialCity')
                        <p class="form-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
    </x-forms.collapsible-section>
    <x-forms.collapsible-section title="Add a message" :expanded="$messageOpen" wire:click="$toggle('messageOpen')">
        <div class="donation-widget__field">
            <label for="message"
                >Message
                <span class="donation-widget__muted"
                    >Private · {{ mb_strlen($billing->donationMessage) }}/500</span
                ></label
            ><textarea
                id="message"
                class="form-control"
                wire:model.live.debounce.750ms="billing.donationMessage"
                maxlength="500"
                rows="4"
            ></textarea>
            @error('billing.donationMessage')
                <p class="form-error" role="alert">{{ $message }}</p>
            @enderror
        </div>
    </x-forms.collapsible-section>
    <p>Read our <a class="auth-link" href="{{ route('privacy-policy') }}" wire:navigate>Privacy Policy</a>.</p>
</div>
