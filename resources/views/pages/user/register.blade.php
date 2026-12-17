<x-layouts.wave-split image-side="right" data-auth-transition="true">
    <section class="wave-split__content auth-page">
        <h1 class="auth-page__title">Make Account</h1>
        <p class="auth-page__subtitle">Create your account and get started</p>
        <form x-data="{ email: '', password: '' }" wire:submit="register" class="auth-form" novalidate>
            <x-forms.input-field
                name="first_name"
                label="First name"
                autocomplete="given-name"
                wire:model="firstName"
                required
            />
            <x-forms.input-field
                name="last_name"
                label="Last name"
                autocomplete="family-name"
                wire:model="lastName"
                required
            />
            <div class="auth-form__field">
                <label class="auth-form__label" for="email">E-mail</label>
                <input
                    class="auth-form__input form-control"
                    type="email"
                    id="email"
                    name="email"
                    autocomplete="email"
                    placeholder="name@example.com"
                    wire:model="email"
                    x-model="email"
                    aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                    @if ($errors->has('email')) aria-describedby="email-error" @endif
                    required
                />
                @if ($errors->has('email'))
                    <p class="form-error" id="email-error">{{ $errors->first('email') }}</p>
                @endif
            </div>
            <x-forms.input-field
                name="password"
                label="Password"
                type="password"
                autocomplete="new-password"
                placeholder="Create a password"
                wire:model="password"
                x-model="password"
                required
                requirements
            />
            <div class="auth-form__actions">
                <button
                    class="main-button auth-form__submit"
                    type="submit"
                    x-bind:disabled="!email.trim() || !password"
                    wire:loading.attr="disabled"
                    wire:target="register"
                >
                    <span wire:loading.remove wire:target="register">Register</span>
                    <span wire:loading wire:target="register">Registering...</span>
                </button>
                <a href="{{ route('login.show') }}" class="auth-link" wire:navigate.hover>
                    Already have an account? <span class="auth-link--brand">Log in</span></a
                >
            </div>
        </form>
    </section>
</x-layouts.wave-split>
