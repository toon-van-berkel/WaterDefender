@props(['id', 'label', 'step' => 'any'])

<div class="amount-input">
    <label for="{{ $id }}">{{ $label }}</label>
    <div class="amount-input__control">
        @isset($currency)
            <div class="amount-input__currency">{{ $currency }}</div>
        @endisset
        <input id="{{ $id }}" class="form-control" type="number" step="{{ $step }}" {{ $attributes }} />
    </div>
    {{ $slot }}
</div>
