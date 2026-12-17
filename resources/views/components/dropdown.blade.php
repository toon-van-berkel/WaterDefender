@props(['name', 'label', 'options', 'placeholder' => null, 'disabled' => false, 'id' => null])

<div class="dropdown" data-required="{{ $attributes->has('required') ? 'true' : 'false' }}">
    <select
        id="{{ $id ?? str_replace('.', '-', $name) }}"
        name="{{ $name }}"
        class="dropdown__trigger form-control"
        aria-label="{{ $label }}"
        @disabled($disabled)
        {{ $attributes }}
    >
        @if ($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach ($options as $value => $optionLabel)
            <option value="{{ $value }}">{{ $optionLabel }}</option>
        @endforeach
    </select>
</div>
