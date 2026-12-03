@props(['donatedAmount', 'width' => null, 'height' => null])

<div
    class="playground-wrapper"
    style="
        --playground-width: {{ $width ?? '100%' }};
        --playground-max-width: {{ $width ?? '700px' }};
        --playground-height: {{ $height ?? 'clamp(300px, 60dvh, 700px)' }};
    "
>
    <span><b>Your impact:</b> {{ $donatedAmount }} plastic bottles</span>
    <div
        id="playground"
        role="region"
        aria-label="Interactive playground that shows your impact"
        data-donated-amount="{{ $donatedAmount }}"
        wire:ignore
    ></div>

    <p class="playground-hint">Grab a bottle using your cursor.</p>

    <noscript>
        <div class="playground-fallback">
            <p>The interactive playground requires JavaScript.</p>
            <p>Your impact: {{ $donatedAmount }} plastic bottles</p>
        </div>
    </noscript>
</div>
