@props(['name', 'size' => 24, 'color' => 'currentColor',])

<x-dynamic-component
    :component="'svg.' . $name"
    {{
        $attributes->merge([
            'width' => $size,
            'height' => $size,
            'color' => $color,
            'aria-hidden' => 'true',
            'focusable' => 'false',
        ])
    }}
/>
