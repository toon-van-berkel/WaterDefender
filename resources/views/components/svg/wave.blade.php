@props([
    'path' => null,
    'viewBox' => '0 0 1440 100',
])

@php
    $paths = [
        'M0 46C190 70 340 78 520 48s350-30 530 2 250 24 390-4v54H0Z',
        'M0 54c160-18 300-18 450 4s290 24 450-5 320-25 540 5v42H0Z',
        'M0 48c170 22 310 18 470-3s300-22 460 4 315 25 510-2v53H0Z',
        'M0 52c140 18 290 20 440-2s300-24 470 2 320 22 530-4v52H0Z',
        'M0 44c210 34 350 22 520-2s330-18 500 6 260 22 420-3v55H0Z',
    ];

    $path ??= $paths[array_rand($paths)];
@endphp

<svg
    {{ $attributes }}
    xmlns="http://www.w3.org/2000/svg"
    viewBox="{{ $viewBox }}"
    preserveAspectRatio="none"
    fill="none"
>
    <path d="{{ $path }}" fill="currentColor" />
</svg>
