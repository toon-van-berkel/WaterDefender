<div class="donation-widget__pair">
    @foreach (['paymentFirstName' => ['First name', 'given-name'], 'paymentLastName' => ['Last name', 'family-name']]
        as $field => [$label, $autocomplete])
        <div class="donation-widget__field">
            <label for="{{ $field }}">{{ $label }}</label>
            <input
                id="{{ $field }}"
                class="form-control"
                wire:model.live.blur="{{ $field }}"
                type="text"
                autocomplete="{{ $autocomplete }}"
                required
                maxlength="100"
                aria-invalid="{{ $errors->has($field) ? 'true' : 'false' }}"
            />
            @error($field)
                <p class="form-error" role="alert">{{ $message }}</p>
            @enderror
        </div>
    @endforeach
</div>
