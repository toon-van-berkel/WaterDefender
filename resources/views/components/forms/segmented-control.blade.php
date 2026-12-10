@props(['name', 'options', 'legend' => null, 'disabled' => []])

<fieldset class="segmented-control" @if ($legend) aria-label="{{ $legend }}" @endif>
    @if ($legend)
        <legend class="sr-only">{{ $legend }}</legend>
    @endif
    <span class="segmented-control__indicator" aria-hidden="true"></span>
    @foreach ($options as $value => $label)
        <label class="segmented-control__option">
            <input
                class="sr-only"
                type="radio"
                name="{{ $name }}"
                value="{{ $value }}"
                {{ $attributes->whereStartsWith('wire:model') }}
                @disabled(in_array($value, $disabled, true))
            />
            <span>{{ $label }}</span>
        </label>
    @endforeach
</fieldset>
