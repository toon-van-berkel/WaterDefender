@props(['leftImage', 'topImage', 'bottomImage', 'label' => 'Photographic gallery'])

@php($galleryId = 'image-gallery-' . \Illuminate\Support\Str::random(8))

<svg
    {{ $attributes->merge(['class' => 'image-gallery']) }}
    viewBox="0 0 640 420"
    xmlns="http://www.w3.org/2000/svg"
    role="img"
    aria-label="{{ $label }}"
>
    <defs>
        <clipPath id="{{ $galleryId }}-left">
            <path d="M0 0H350C377.5 70 322.5 140 350 210C377.5 280 322.5 350 350 420H0Z" />
        </clipPath>
        <clipPath id="{{ $galleryId }}-top">
            <path d="M350 0H660V210C607.5 227.5 492.5 192.5 350 210C322.5 140 377.5 70 350 0Z" />
        </clipPath>
        <clipPath id="{{ $galleryId }}-bottom">
            <path d="M350 210C492.5 192.5 607.5 227.5 660 210V420H350C322.5 350 377.5 280 350 210Z" />
        </clipPath>
    </defs>
    <image
        href="{{ $leftImage }}"
        x="0"
        y="0"
        width="400"
        height="420"
        preserveAspectRatio="xMidYMid slice"
        clip-path="url(#{{ $galleryId }}-left)"
        loading="lazy"
    />
    <image
        href="{{ $topImage }}"
        x="310"
        y="0"
        width="330"
        height="240"
        preserveAspectRatio="xMidYMid slice"
        clip-path="url(#{{ $galleryId }}-top)"
        loading="lazy"
    />
    <image
        href="{{ $bottomImage }}"
        x="310"
        y="180"
        width="330"
        height="240"
        preserveAspectRatio="xMidYMid slice"
        clip-path="url(#{{ $galleryId }}-bottom)"
        loading="lazy"
    />
    <path
        class="image-gallery__separator"
        d="M350 -20C377.5 50 322.5 140 350 210C377.5 280 322.5 370 350 440M350 210C492.5 192.5 607.5 227.5 660 210"
    />
</svg>
