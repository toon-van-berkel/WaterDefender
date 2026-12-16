<section class="profile-page__section" aria-labelledby="additional-information-title">
    <h2 id="additional-information-title">Additional information</h2>

    @if ($editingProfile)
        <div class="profile-page__form-grid profile-page__form-grid--donor">
            <label class="profile-page__field">
                <span>Donor type</span>
                <select class="form-control" wire:model.live="profile.donor_type">
                    <option value="">Select donor type</option>
                    <option value="personal">Personal</option>
                    <option value="business">Business</option>
                </select>
                @error('profile.donor_type')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </label>
            @if (($profile['donor_type'] ?? '') === 'business')
                <label class="profile-page__field">
                    <span>Company name</span>
                    <input
                        class="form-control"
                        type="text"
                        wire:model="profile.company_name"
                        autocomplete="organization"
                    />
                    @error('profile.company_name')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </label>
            @endif
        </div>
    @else
        <dl class="profile-page__details profile-page__details--donor">
            <div>
                <dt>Donor type</dt>
                <dd>
                    {{
                        $donorType !== ''
                            ? ucfirst($donorType)
                            : 'Not provided'
                    }}
                </dd>
            </div>
            <div>
                <dt>Company name</dt>
                <dd>{{ $companyName !== '' ? $companyName : 'Not provided' }}</dd>
            </div>
        </dl>
    @endif

    <div class="profile-page__address-grid">
        <section class="profile-page__address" aria-labelledby="living-details-title">
            <h3 id="living-details-title">Living</h3>
            @if ($editingProfile)
                <div class="profile-page__address-fields">
                    <label class="profile-page__field">
                        <span>Residential address</span>
                        <input
                            class="form-control"
                            type="text"
                            wire:model="profile.residential_address"
                            autocomplete="address-line1"
                        />
                        @error('profile.residential_address')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </label>
                    <label class="profile-page__field">
                        <span>Postal code</span>
                        <input
                            class="form-control"
                            type="text"
                            wire:model="profile.residential_postal_code"
                            autocomplete="postal-code"
                        />
                        @error('profile.residential_postal_code')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </label>
                    <label class="profile-page__field">
                        <span>City</span>
                        <input
                            class="form-control"
                            type="text"
                            wire:model="profile.place_of_residence"
                            autocomplete="address-level2"
                        />
                        @error('profile.place_of_residence')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </label>
                    <label class="profile-page__field">
                        <span>Country</span>
                        <select class="form-control" wire:model.live="profile.country" autocomplete="country-name">
                            <option value="">Select a country</option>
                            @foreach ($countries as $code => $country)
                                <option value="{{ $code }}">{{ $country }}</option>
                            @endforeach
                        </select>
                        @error('profile.country')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </label>
                </div>
            @else
                <dl class="profile-page__address-details">
                    <div>
                        <dt>Residential address</dt>
                        <dd>
                            {{
                                $residentialAddress !== ''
                                    ? $residentialAddress
                                    : 'Not provided'
                            }}
                        </dd>
                    </div>
                    <div>
                        <dt>Postal code</dt>
                        <dd>
                            {{
                                $residentialPostalCode !== ''
                                    ? $residentialPostalCode
                                    : 'Not provided'
                            }}
                        </dd>
                    </div>
                    <div>
                        <dt>City</dt>
                        <dd>
                            {{
                                $residentialCity !== ''
                                    ? $residentialCity
                                    : 'Not provided'
                            }}
                        </dd>
                    </div>
                    <div>
                        <dt>Country</dt>
                        <dd>{{ $countryName !== '' ? $countryName : 'Not provided' }}</dd>
                    </div>
                </dl>
            @endif
        </section>

        <section class="profile-page__address" aria-labelledby="billing-details-title">
            <h3 id="billing-details-title">Billing</h3>
            @if ($editingProfile)
                <div class="profile-page__address-fields">
                    <label class="profile-page__field">
                        <span>Billing address</span>
                        <input
                            class="form-control"
                            type="text"
                            wire:model="profile.billing_address"
                            autocomplete="billing address-line1"
                        />
                        @error('profile.billing_address')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </label>
                    <label class="profile-page__field">
                        <span>Postal code</span>
                        <input
                            class="form-control"
                            type="text"
                            wire:model="profile.billing_postal_code"
                            autocomplete="billing postal-code"
                        />
                        @error('profile.billing_postal_code')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </label>
                    <label class="profile-page__field">
                        <span>City</span>
                        <input
                            class="form-control"
                            type="text"
                            wire:model="profile.billing_city"
                            autocomplete="billing address-level2"
                        />
                        @error('profile.billing_city')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </label>
                    <div class="profile-page__field">
                        <span>Country</span>
                        <p>{{
                            $countries[$profile['country'] ?? ''] ??
                                'Not provided'
                        }}</p>
                        <span class="profile-page__muted">Uses the country in your living details.</span>
                    </div>
                </div>
            @else
                <dl class="profile-page__address-details">
                    <div>
                        <dt>Billing address</dt>
                        <dd>
                            {{
                                $billingAddress !== ''
                                    ? $billingAddress
                                    : 'Not provided'
                            }}
                        </dd>
                    </div>
                    <div>
                        <dt>Postal code</dt>
                        <dd>
                            {{
                                $billingPostalCode !== ''
                                    ? $billingPostalCode
                                    : 'Not provided'
                            }}
                        </dd>
                    </div>
                    <div>
                        <dt>City</dt>
                        <dd>{{ $billingCity !== '' ? $billingCity : 'Not provided' }}</dd>
                    </div>
                    <div>
                        <dt>Country</dt>
                        <dd>{{ $countryName !== '' ? $countryName : 'Not provided' }}</dd>
                    </div>
                </dl>
                <p class="profile-page__muted">Billing country follows your living country.</p>
            @endif
        </section>
    </div>
</section>
