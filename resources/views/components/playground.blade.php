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

    <button
        class="button button--primary playground-play"
        type="button"
        data-playground-start
        aria-controls="playground"
    >
        <span class="playground-play__icon" aria-hidden="true">&#9654;</span>
        <span>Click to play</span>
    </button>

    <p class="playground-hint" hidden>Grab a bottle using your cursor.</p>

    <noscript>
        <div class="playground-fallback">
            <p>The interactive playground requires JavaScript.</p>
            <p>Your impact: {{ $donatedAmount }} plastic bottles</p>
        </div>
    </noscript>
</div>
