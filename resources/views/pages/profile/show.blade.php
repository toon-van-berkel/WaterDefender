<main class="profile-page" aria-labelledby="profile-title">
    <header class="profile-page__header">
        <p class="profile-page__eyebrow">Account</p>
        <h1 id="profile-title">Profile</h1>
        <p>Manage your personal information, privacy and account security.</p>
    </header>

    <section class="profile-page__section" aria-labelledby="personal-information-title">
        <h2 id="personal-information-title">Personal information</h2>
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
    </section>

    <section class="profile-page__section" aria-labelledby="additional-information-title">
        <h2 id="additional-information-title">Additional information</h2>
        <dl class="profile-page__details profile-page__details--additional">
            <div>
                <dt>Street address</dt>
                <dd>Not provided</dd>
            </div>
            <div>
                <dt>Postal code</dt>
                <dd>Not provided</dd>
            </div>
            <div>
                <dt>City</dt>
                <dd>Not provided</dd>
            </div>
            <div>
                <dt>Country</dt>
                <dd>Not provided</dd>
            </div>
            <div>
                <dt>Company name</dt>
                <dd>Not provided</dd>
            </div>
        </dl>
    </section>

    <section class="profile-page__section" aria-labelledby="privacy-security-title">
        <h2 id="privacy-security-title">Privacy and security</h2>
        <div class="profile-page__privacy">
            <label class="profile-page__toggle">
                <input type="checkbox" wire:model.live="isPublic" />
                <span>
                    <span class="profile-page__toggle-title">Public profile</span>
                    <span class="profile-page__muted">Allow other supporters to view your profile.</span>
                </span>
            </label>
        </div>
        <p class="profile-page__status">Your profile is {{ $isPublic ? 'public' : 'private' }}.</p>
        <div class="profile-page__security">
            <h3>Account security</h3>
            <p class="profile-page__muted">Your account is protected by your login credentials. Security management options will appear here when available.</p>
        </div>
    </section>
</main>
