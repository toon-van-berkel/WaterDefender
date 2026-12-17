@extends('layouts.app', ['title' => 'Activate account'])

@section('content')
    <x-layouts.wave-split image-side="right" data-auth-transition="true">
        <section class="wave-split__content auth-page" aria-labelledby="activation-title">
            <h1 class="auth-page__title" id="activation-title">Activate your account</h1>
            <p class="auth-page__subtitle">Confirm your name and choose a password to activate your WaterDefender account.</p>

            <form method="POST" action="{{ request()->fullUrl() }}" class="auth-form">
                @csrf

                <x-forms.input-field
                    name="first_name"
                    label="First name"
                    autocomplete="given-name"
                    :value="old('first_name', $firstName)"
                    required
                />
                <x-forms.input-field
                    name="last_name"
                    label="Last name"
                    autocomplete="family-name"
                    :value="old('last_name', $lastName)"
                    required
                />
                <x-forms.input-field
                    name="password"
                    label="Password"
                    type="password"
                    autocomplete="new-password"
                    placeholder="Create a password"
                    required
                    requirements
                />
                <x-forms.input-field
                    name="password_confirmation"
                    label="Confirm password"
                    type="password"
                    autocomplete="new-password"
                    placeholder="Confirm your password"
                    required
                />

                <div class="auth-form__actions">
                    <x-button type="submit" class="auth-form__submit">Activate account</x-button>
                </div>
            </form>
        </section>
    </x-layouts.wave-split>

@endsection
