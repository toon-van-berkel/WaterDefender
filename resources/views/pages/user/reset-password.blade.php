<x-layouts.wave-split>
    <section class="wave-split__content auth-page">
        <h1 class="auth-page__title">Choose a new password</h1>
        <p class="auth-page__subtitle">Confirm the email address that received your password change link.</p>

        <form method="POST" action="{{ route('password.update') }}" class="auth-form">
            @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}" />
            <div class="auth-form__field">
                <label class="auth-form__label" for="email">Email</label>
                <input
                    class="auth-form__input form-control"
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', $request->email) }}"
                    autocomplete="email"
                    required
                />
                @error('email')
                    <p class="form-error" role="alert">{{ $message }}</p>
                @enderror
            </div>
            <div class="auth-form__field">
                <label class="auth-form__label" for="password">New password</label>
                <input
                    class="auth-form__input form-control"
                    type="password"
                    id="password"
                    name="password"
                    autocomplete="new-password"
                    required
                />
                @error('password')
                    <p class="form-error" role="alert">{{ $message }}</p>
                @enderror
            </div>
            <div class="auth-form__field">
                <label class="auth-form__label" for="password_confirmation">Confirm new password</label>
                <input
                    class="auth-form__input form-control"
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    autocomplete="new-password"
                    required
                />
            </div>
            <div class="auth-form__actions">
                <button class="main-button auth-form__submit" type="submit">Update password</button>
            </div>
        </form>
    </section>
</x-layouts.wave-split>
