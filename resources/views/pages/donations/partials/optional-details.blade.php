<div class="donation-widget__optional">
    @if (!$authenticated)
        <label class="donation-widget__checkbox"
            ><input type="checkbox" wire:model.live.debounce.500ms="createAccount" /><span
                >Create an account using these details.<span class="donation-widget__muted"
                    >Save your details and manage future donations easily.</span
                ></span
            ></label
        >
    @endif
    <x-forms.collapsible-section
        title="Add billing address"
        :expanded="$billingAddressOpen"
        wire:click="$toggle('billingAddressOpen')"
    >
        <div class="donation-widget__optional">
            <div class="donation-widget__field">
                <label for="address">Address</label
                ><input
                    id="address"
                    class="form-control"
                    wire:model.live.debounce.750ms="address"
                    type="text"
                    autocomplete="street-address"
                />
            </div>
            <div class="donation-widget__pair">
                <div class="donation-widget__field">
                    <label for="postalCode">Postal code</label
                    ><input
                        id="postalCode"
                        class="form-control"
                        wire:model.live.debounce.750ms="postalCode"
                        type="text"
                        autocomplete="postal-code"
                    />
                </div>
                <div class="donation-widget__field">
                    <label for="city">City</label
                    ><input
                        id="city"
                        class="form-control"
                        wire:model.live.debounce.750ms="city"
                        type="text"
                        autocomplete="address-level2"
                    />
                </div>
            </div>
        </div>
    </x-forms.collapsible-section>
    <x-forms.collapsible-section title="Add a message" :expanded="$messageOpen" wire:click="$toggle('messageOpen')">
        <div class="donation-widget__field">
            <label for="message"
                >Message
                <span class="donation-widget__muted">Private · {{ mb_strlen($donationMessage) }}/500</span></label
            ><textarea
                id="message"
                class="form-control"
                wire:model.live.debounce.750ms="donationMessage"
                maxlength="500"
                rows="4"
            ></textarea>
        </div>
    </x-forms.collapsible-section>
    <p>Read our <a class="auth-link" href="{{ route('privacy-policy') }}" wire:navigate>Privacy Policy</a>.</p>
</div>
