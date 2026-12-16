<x-layouts.wave-split data-auth-transition="true">
    <section class="wave-split__content auth-page">
        <h1 class="auth-page__title">Welcome back</h1>
        <p class="auth-page__subtitle">Log in to your account</p>
        @if ($errors->has('email') && filter_var($email, FILTER_VALIDATE_EMAIL))
            <div class="form-error auth-form__error--general" role="alert">
                <span aria-hidden="true">!</span>
                <span> Your email address or password is incorrect. </span>
            </div>
        @endif
        <form x-data="{ email: '', password: '' }" wire:submit="login" class="auth-form" novalidate>
            <div class="auth-form__field">
                <label class="auth-form__label" for="email">E-mail</label>
                <input
                    class="auth-form__input form-control"
                    type="email"
                    id="email"
                    name="email"
                    autocomplete="username"
                    placeholder="name@example.com"
                    wire:model="email"
                    x-model="email"
                    aria-invalid="{{ $errors->has('email') && !filter_var($email, FILTER_VALIDATE_EMAIL) ? 'true' : 'false' }}"
                    @if ($errors->has('email') && !filter_var($email, FILTER_VALIDATE_EMAIL)) aria-describedby="email-error" @endif
                    required
                />
                @if ($errors->has('email') && !filter_var($email, FILTER_VALIDATE_EMAIL))
                    <p class="form-error" id="email-error">{{ $errors->first('email') }}</p>
                @endif
            </div>

            <div class="auth-form__field">
                <div class="auth-form__label-row" data-required-label>
                    <label class="auth-form__label" for="password">Password</label>
                    <a href="{{ route('password.request') }}" class="auth-link auth-link--brand" wire:navigate
                        >Forgot your password?</a
                    >
                </div>
                <input
                    class="auth-form__input form-control"
                    type="password"
                    id="password"
                    name="password"
                    autocomplete="current-password"
                    placeholder="Enter your password"
                    wire:model="password"
                    x-model="password"
                    aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                    @if ($errors->has('password')) aria-describedby="password-error" @endif
                    required
                />
                @if ($errors->has('password'))
                    <p class="form-error" id="password-error">{{ $errors->first('password') }}</p>
                @endif
            </div>
            <div class="auth-form__remember">
                <label class="auth-form__checkbox" for="remember">
                    <input wire:model="remember" type="checkbox" id="remember" name="remember" />Remember me
                </label>
            </div>
            <div class="auth-form__actions">
                <button
                    class="main-button auth-form__submit"
                    type="submit"
                    x-bind:disabled="!email.trim() || !password"
                    wire:loading.attr="disabled"
                    wire:target="login"
                >
                    <span wire:loading.remove wire:target="login">Log in</span>
                    <span wire:loading wire:target="login">Logging in...</span>
                </button>
                <a href="{{ route('register.show') }}" class="auth-link" wire:navigate.hover
                    >Don't have an account yet? <span class="auth-link--brand">Register</span></a
                >
            </div>
        </form>
    </section>
</x-layouts.wave-split>
