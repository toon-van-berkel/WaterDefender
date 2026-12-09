@props(['title', 'expanded' => false])

<section class="collapsible-section">
    <button
        type="button"
        class="collapsible-section__trigger"
        aria-expanded="{{ $expanded ? 'true' : 'false' }}"
        {{ $attributes }}
    >
        {{ $title }} <x-icon name="arrow-right" size="18" />
    </button>
    @if ($expanded)
        <div class="collapsible-section__content">{{ $slot }}</div>
    @endif
</section>
