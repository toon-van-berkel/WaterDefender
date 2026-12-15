@props([
    'variant' => 'main',
    'size' => 'md',
    'fullWidth' => false,
    'disabled' => false,
    'icon' => null,
    'iconPosition' => 'after',
    'href' => null,
    'type' => 'button',
])

@php
    $variantClass = match ($variant) {
        'main', 'cta', 'alt', 'ex', 'blank', 'off', 'danger' => $variant . '-button',
        default => 'main-button',
    };
    $sizeClass = in_array($size, ['sm', 'lg'], true) ? 'button--size-' . $size : null;
    $classes = collect([$variantClass, $sizeClass, $fullWidth ? 'button-full-width' : null])
        ->filter()
        ->implode(' ');
@endphp

@if ($href && !$disabled)
    <a
        {{
            $attributes->merge([
                'class' => $classes,
                'href' => $href,
            ])
        }}
    >
        @if ($icon && $iconPosition === 'before')
            <x-icon :name="$icon" size="18" />
        @endif
        {{ $slot }}
        @if ($icon && $iconPosition === 'after')
            <x-icon :name="$icon" size="18" />
        @endif
    </a>
@elseif ($href && $disabled)
    <span
        {{
            $attributes->merge([
                'class' => $classes,
                'aria-disabled' => 'true',
            ])
        }}
        tabindex="-1"
    >
        @if ($icon && $iconPosition === 'before')
            <x-icon :name="$icon" size="18" />
        @endif
        {{ $slot }}
        @if ($icon && $iconPosition === 'after')
            <x-icon :name="$icon" size="18" />
        @endif
    </span>
@else
    <button
        {{
            $attributes->merge([
                'class' => $classes,
                'type' => $type,
                'disabled' => $disabled,
            ])
        }}
    >
        @if ($icon && $iconPosition === 'before')
            <x-icon :name="$icon" size="18" />
        @endif
        {{ $slot }}
        @if ($icon && $iconPosition === 'after')
            <x-icon :name="$icon" size="18" />
        @endif
    </button>
@endif
