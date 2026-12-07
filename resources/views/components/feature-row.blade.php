@props(['label', 'title', 'reverse' => false])

<article class="feature-row{{ $reverse ? ' feature-row--reverse' : '' }}">
    {{ $visual }}
    <div class="feature-row__content">
        <p class="feature-row__label">{{ $label }}</p>
        <h3>{{ $title }}</h3>
        <p>{{ $slot }}</p>
    </div>
</article>
