@props(['name', 'label', 'type' => 'text', 'required' => false, 'requirements' => false])

<div class="auth-form__field" @if ($type === 'password') x-data="{ visible: false }" @endif>
    <div class="auth-form__label-row">
        <label class="auth-form__label" for="{{ $name }}">
            {{ $label }}
            @if ($required)
                <span class="form-required-indicator" aria-hidden="true"></span>
            @endif
        </label>
        @if ($type === 'password')
            <button
                type="button"
                class="auth-link auth-link--brand"
                x-on:click="visible = !visible"
                x-bind:aria-pressed="visible"
                x-bind:aria-label="(visible ? 'Hide ' : 'Show ') + '{{ $name === 'password_confirmation' ? 'password confirmation' : 'password' }}'"
                x-text="visible ? 'Hide password' : 'Show password'"
            >
                Show password
            </button>
        @endif
    </div>
    <input
        {{
            $attributes->merge([
                'class' => 'auth-form__input form-control',
            ])
        }}
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        @if ($type === 'password') x-bind:type="visible ? 'text' : 'password'" @endif
        @required($required)
        aria-invalid="{{ $errors->has($name) ? 'true' : 'false' }}"
        @if ($errors->has($name)) aria-describedby="{{ $name }}-error" @endif
    />
    @if ($requirements && app()->isProduction())
        <p class="form-required-note">Use at least 12 characters with uppercase and lowercase letters, numbers and symbols.</p>
    @endif
    @error($name)
        <p class="form-error" id="{{ $name }}-error" role="alert">{{ $message }}</p>
    @enderror
    {{ $slot }}
</div>
