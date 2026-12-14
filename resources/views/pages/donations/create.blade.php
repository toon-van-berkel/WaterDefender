@php
    $authenticated = auth()->check();
    $visibleSteps = $authenticated ? [1, 3] : [1, 2, 3];
    $stepLabels = [
        1 => 'Donation',
        2 => 'Your details',
        3 => 'Payment',
    ];
    $activeIndex = array_search($step, $visibleSteps, true);
    $activeIndex = $activeIndex === false ? 0 : $activeIndex;
@endphp

<x-layouts.wave-split :image="asset('donate-background.jpg')" class="wave-split--donation">
    <section class="donation-widget" aria-labelledby="donation-title">
        <header class="donation-widget__header">
            <h1 id="donation-title">Donate</h1>
            <p class="form-required-note">Fields marked with <span aria-hidden="true">*</span> are required.</p>
            <x-forms.step-progress :steps="$visibleSteps" :current="$step" :labels="$stepLabels" />
        </header>
        <x-forms.multi-step :active-index="$activeIndex">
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
            @if (!$authenticated)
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
                    <div class="donation-widget__optional">
                        <label class="donation-widget__checkbox"
                            ><input type="checkbox" wire:model.live.debounce.500ms="createAccount" /><span
                                >Create an account using these details.<span class="donation-widget__muted"
                                    >Save your details and manage future donations easily.</span
                                ></span
                            ></label
                        >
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
                        <x-forms.collapsible-section
                            title="Add a message"
                            :expanded="$messageOpen"
                            wire:click="$toggle('messageOpen')"
                        >
                            <div class="donation-widget__field">
                                <label for="message"
                                    >Message
                                    <span class="donation-widget__muted"
                                        >Private · {{ mb_strlen($message) }}/500</span
                                    ></label
                                ><textarea
                                    id="message"
                                    class="form-control"
                                    wire:model.live.debounce.750ms="message"
                                    maxlength="500"
                                    rows="4"
                                ></textarea>
                            </div>
                        </x-forms.collapsible-section>
                        <p>Read our <a class="auth-link" href="{{ route('privacy-policy') }}" wire:navigate>Privacy Policy</a>.</p>
                    </div>
                    <div class="donation-widget__actions">
                        <button type="button" class="alt-button" wire:click="previousStep">Back</button
                        ><button type="button" class="cta-button" wire:click="nextStep">Continue</button>
                    </div>
                </section>
            @endif
            <section
                class="multi-step__slide"
                aria-labelledby="overview-step-title"
                aria-hidden="{{ $step === 3 ? 'false' : 'true' }}"
                @if ($step !== 3) inert @endif
            >
                <h2 id="overview-step-title" tabindex="-1">Overview and payment</h2>
                <dl class="donation-widget__summary">
                    <div>
                        <dt>Donation</dt>
                        <dd>
                            €{{ number_format((float) $amount, 2) }} {{ $currency }} · {{ $frequency === 'monthly' ? 'Monthly' : 'One-time' }}
                        </dd>
                    </div>
                    <div>
                        <dt>Donor</dt>
                        <dd>{{ $firstName }} {{ $lastName }}</dd>
                    </div>
                    @if ($companyName)
                        <div>
                            <dt>Company</dt>
                            <dd>{{ $companyName }}</dd>
                        </div>
                    @endif
                    @if ($address || $postalCode || $city)
                        <div>
                            <dt>Billing address</dt>
                            <dd>{{ $address }}, {{ $postalCode }} {{ $city }}</dd>
                        </div>
                    @endif
                    @if ($message)
                        <div>
                            <dt>Message</dt>
                            <dd>{{ $message }}</dd>
                        </div>
                    @endif
                </dl>
                @if ($authenticated)
                    <p>Using your existing account information.</p>
                @else
                    <p>Continuing as a guest.</p>
                @endif
                @if ($frequency === 'monthly')
                    <p class="donation-widget__muted">Monthly donations recur until cancelled. <a class="auth-link" href="{{ route('monthly-donations') }}" wire:navigate>Learn more about monthly donations</a>.</p>
                @endif
                @if ($step === 3)
                    <section
                        wire:key="stripe-payment"
                        x-data="stripeCheckout(@js(config('services.stripe.key')))"
                        class="donation-widget__payment"
                        aria-labelledby="payment-title"
                    >
                        <h3 id="payment-title">Payment method</h3>

                        <p x-show="loading" role="status">Loading payment methods...</p>

                        <div wire:ignore>
                            <div x-ref="payment"></div>
                        </div>

                        <p x-show="error" x-text="error" class="form-error" role="alert"></p>

                        @error('payment')
                            <p class="form-error" role="alert">{{ $message }}</p>
                        @enderror

                        <p class="donation-widget__muted">By donating, you agree to the <a class="auth-link" href="{{ route('donation-terms') }}" wire:navigate> Donation Terms </a>.</p>

                        <div class="donation-widget__actions">
                            <button
                                type="button"
                                class="alt-button"
                                wire:click="previousStep"
                                x-bind:disabled="submitting"
                            >
                                Back
                            </button>

                            <button
                                type="button"
                                class="cta-button"
                                x-on:click="confirm()"
                                x-bind:disabled="!ready || submitting"
                            >
                                <span x-show="!submitting">Donate</span>
                                <span x-show="submitting">Processing...</span>
                            </button>
                        </div>
                    </section>
                @endif
            </section>
        </x-forms.multi-step>
    </section>
</x-layouts.wave-split>
