@extends('layouts.app', ['title' => 'Forgot password'])

@section('content')
    <x-layouts.wave-split>
        <section class="wave-split__content auth-page">
            <h1 class="auth-page__title">Reset your password</h1>
            <p class="auth-page__subtitle">Enter your account email and we will send a secure password change link.</p>

            @if (session('status'))
                <p class="auth-form__success" role="status">{{ session('status') }}</p>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="auth-form">
                @csrf
                <div class="auth-form__field">
                    <label class="auth-form__label" for="email">Email</label>
                    <input
                        class="auth-form__input form-control"
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        autocomplete="email"
                        required
                    />
                    @error('email')
                        <p class="form-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>
                <div class="auth-form__actions">
                    <button class="main-button auth-form__submit" type="submit">Email password change link</button>
                    <a class="auth-link" href="{{ route('login.show') }}">Return to login</a>
                </div>
            </form>
        </section>
    </x-layouts.wave-split>
@endsection
