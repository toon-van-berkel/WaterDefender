@props(['image' => asset('images/sailcom-sail-boat.webp'), 'imageSide' => 'left'])

@php
    $imageSide = in_array($imageSide, ['left', 'right'], true) ? $imageSide : 'left';
    $clipId = 'wave-split-' . Illuminate\Support\Str::uuid();
@endphp

<div
    {{
        $attributes->merge([
            'class' => 'wave-split wave-split--image-' . $imageSide,
        ])
    }}
    style="--wave-split-image: url('{{ $image }}')"
>
    <svg class="wave-split__definitions" aria-hidden="true" focusable="false">
        <defs>
            <clipPath id="{{ $clipId }}" clipPathUnits="objectBoundingBox">
                @if ($imageSide === 'left')
                    <path d="M1 0H0.6C0.575 0.18 0.52 0.32 0.55 0.5C0.58 0.66 0.49 0.82 0.5 1H1V0Z" />
                @else
                    <path d="M0 0H0.4C0.425 0.18 0.48 0.32 0.45 0.5C0.42 0.66 0.51 0.82 0.5 1H0V0Z" />
                @endif
            </clipPath>
        </defs>
    </svg>

    <div class="wave-split__background" aria-hidden="true">
        <img src="{{ $image }}" alt="" />
    </div>

    <div class="wave-split__panel-shell">
        <div class="wave-split__panel" style="clip-path: url('#{{ $clipId }}')">
            <div class="wave-split__content">{{ $slot }}</div>
        </div>
    </div>
</div>
