@props([
    'href',
    'image',
    'imageAlt',
    'title',
    'action',
    'imagePosition' => 'center center',
    'imagePositionMobile' => 'center center',
    'brightness' => 1,
    'contrast' => 1,
])

<a
    {{
        $attributes->merge([
            'class' => 'card card--interactive editorial-card',
        ])
    }}
    href="{{ $href }}"
>
    <span class="editorial-card__image-wrap">
        <img
            class="editorial-card__image"
            src="{{ $image }}"
            alt="{{ $imageAlt }}"
            style="--editorial-image-brightness: {{ $brightness }}; --editorial-image-contrast: {{ $contrast }}; --editorial-image-position: {{ $imagePosition }}; --editorial-image-position-mobile: {{ $imagePositionMobile }}"
            loading="lazy"
        />
    </span>
    <div class="editorial-card__content">
        <h3>{{ $title }}</h3>
        <p class="editorial-card__description">{{ $slot }}</p>
        <span class="expanding-action">
            <span class="expanding-action__icon" aria-hidden="true">&rarr;</span>
            <span>{{ $action }}</span>
        </span>
    </div>
</a>
