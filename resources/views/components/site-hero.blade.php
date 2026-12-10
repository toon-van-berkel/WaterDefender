@props(['background', 'titleId' => 'page-title'])

<section
    {{ $attributes->merge(['class' => 'site-hero']) }}
    style="--site-hero-background: url('{{ $background }}')"
    aria-labelledby="{{ $titleId }}"
>
    <div class="container">
        <div class="site-hero__content">
            @isset($eyebrow)
                <p class="home__eyebrow">{{ $eyebrow }}</p>
            @endisset

            <h1 id="{{ $titleId }}">{{ $title }}</h1>

            @isset($description)
                <div class="site-hero__description">{{ $description }}</div>
            @endisset

            @isset($actions)
                <div class="home__actions">{{ $actions }}</div>
            @endisset
        </div>
    </div>

    <x-svg.wave class="site-hero__wave" style="color: var(--surface-light)" aria-hidden="true" />
</section>
