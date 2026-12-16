@props(['title', 'expanded' => false, 'native' => false])

@if ($native)
    <details class="collapsible-section" {{ $attributes }}>
        <summary class="collapsible-section__trigger">{{ $title }} <x-icon name="arrow-right" size="18" /></summary>
        {{ $slot }}
    </details>
@else
    <section class="collapsible-section">
        <button
            type="button"
            class="collapsible-section__trigger"
            aria-expanded="{{ $expanded ? 'true' : 'false' }}"
            {{ $attributes }}
        >
            {{ $title }} <x-icon name="arrow-right" size="18" />
        </button>
        <div
            class="collapsible-section__content{{ $expanded ? ' collapsible-section__content--expanded' : '' }}"
            aria-hidden="{{ $expanded ? 'false' : 'true' }}"
            @if (!$expanded) inert @endif
        >
            <div class="collapsible-section__content-inner">{{ $slot }}</div>
        </div>
    </section>
@endif
