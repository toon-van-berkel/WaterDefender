<main class="profile-page" aria-labelledby="profile-title">
    <header class="profile-page__header">
        @if ($editingProfile)
            <a class="auth-link" href="{{ route('dashboard.profile') }}" wire:navigate>← Back to profile</a>
            <h1 id="profile-title">Update profile</h1>
        @else
            <h1 id="profile-title">Profile</h1>
            <p>Manage your personal information and addresses.</p>
        @endif
    </header>

    <form wire:submit="saveProfile">
        <section class="profile-page__section" aria-labelledby="personal-information-title">
            <h2 id="personal-information-title">Personal information</h2>
            @if ($editingProfile)
                <div class="profile-page__form-grid">
                    <label class="profile-page__field">
                        <span>First name <span class="profile-page__required" aria-hidden="true">*</span></span>
                        <input
                            class="form-control"
                            type="text"
                            wire:model="profile.first_name"
                            autocomplete="given-name"
                            required
                            maxlength="100"
                        />
                        @error('profile.first_name')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </label>
                    <label class="profile-page__field">
                        <span>Last name <span class="profile-page__required" aria-hidden="true">*</span></span>
                        <input
                            class="form-control"
                            type="text"
                            wire:model="profile.last_name"
                            autocomplete="family-name"
                            required
                            maxlength="100"
                        />
                        @error('profile.last_name')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </label>
                    <label class="profile-page__field">
                        <span>Email <span class="profile-page__required" aria-hidden="true">*</span></span>
                        <input
                            class="form-control"
                            type="email"
                            wire:model.live.blur="profile.email"
                            autocomplete="email"
                            required
                        />
                        @error('profile.email')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </label>
                    @if ($this->emailChanged)
                        <label class="profile-page__field">
                            <span
                                >Current password <span class="profile-page__required" aria-hidden="true">*</span></span
                            >
                            <input
                                class="form-control"
                                type="password"
                                wire:model="currentPassword"
                                autocomplete="current-password"
                                required
                            />
                            @error('currentPassword')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </label>
                        <p class="profile-page__form-note">Enter your current password to confirm this email address change.</p>
                    @endif
                </div>
            @else
                <div class="profile-page__personal">
                    <div class="profile-page__summary">
                        <div class="profile-page__avatar" aria-hidden="true">{{ $initials }}</div>
                        <div>
                            <h3>{{ $name !== '' ? $name : 'Your profile' }}</h3>
                            <p>{{ $email !== '' ? $email : 'Not provided' }}</p>
                        </div>
                    </div>
                    <dl class="profile-page__details">
                        <div>
                            <dt>Name</dt>
                            <dd>{{ $name !== '' ? $name : 'Not provided' }}</dd>
                        </div>
                        <div>
                            <dt>Email</dt>
                            <dd>{{ $email !== '' ? $email : 'Not provided' }}</dd>
                        </div>
                    </dl>
                </div>
                <div class="profile-page__form-actions">
                    <x-button :href="route('dashboard.profile.edit')" wire:navigate>Update Profile</x-button>
                    <x-button
                        variant="alt"
                        wire:click="sendPasswordChangeLink"
                        wire:loading.attr="disabled"
                        wire:target="sendPasswordChangeLink"
                    >
                        Reset password
                    </x-button>
                </div>
                @if ($passwordMessage)
                    <p
                        class="{{ $errors->has('passwordReset') ? 'form-error' : 'profile-page__message' }}"
                        role="status"
                    >{{ $passwordMessage }}</p>
                @endif
            @endif
            @if ($profileMessage)
                <p class="profile-page__message" role="status">{{ $profileMessage }}</p>
            @endif
        </section>

        @include('pages.profile.partials.addresses')
        @if ($editingProfile)
            <div class="profile-page__form-actions">
                <x-button type="submit" wire:loading.attr="disabled" wire:target="saveProfile">Save changes</x-button>
                <x-button variant="alt" :href="route('dashboard.profile')" wire:navigate>Cancel</x-button>
            </div>
        @endif
    </form>
</main>
