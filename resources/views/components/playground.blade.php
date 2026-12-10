@props(['donatedAmount', 'width' => null, 'height' => null])

<div class="bg-primary-dark flex flex-col rounded-3xl p-4 text-white lg:flex-row">
    <div class="flex flex-1 flex-col gap-3 p-4 px-6 pb-8 lg:pb-4">
        <h2 class="font-bold">Contribution</h2>
        <div>
            <h3 class="font-semibold">We took</h3>
            <div class="flex text-4xl font-bold">
                <h4 class="flex-1">{{ $donatedAmount }}</h4>
                <h4 class="flex-1">Bottles</h4>
            </div>
        </div>
        <div>
            <h4>Which is</h4>
            <div class="flex text-4xl font-bold">
                <h4 class="flex-1">{{ $donatedAmount * 0.02 }}</h4>
                <h4 class="flex-1">KG plastic</h4>
            </div>
        </div>
        <h4 class="text-lg">
            Out of the ocean with
            <span class="text-primary-light font-semibold">your</span>
            help!
        </h4>
    </div>
    <div
        class="playground-wrapper flex-2"
        style="
        --playground-width: {{ $width ?? '100%' }};
        --playground-max-width: {{ $width ?? '700px' }};
        --playground-height: {{ $height ?? 'clamp(200px, 60dvh, 350px)' }};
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

    <button class="main-button playground-play" type="button" data-playground-start aria-controls="playground">
        <span class="playground-play__icon" aria-hidden="true">&#9654;</span>
        <span>Click to play</span>
    </button>

        <button
            class="button button--primary playground-play"
            type="button"
            data-playground-start
            aria-controls="playground"
        >
            <span class="playground-play__icon" aria-hidden="true">&#9654;</span>
            <span>Click to play</span>
        </button>

        {{-- <p class="playground-hint" hidden>Grab a bottle using your cursor.</p> --}}

        <noscript>
            <div class="playground-fallback">
                <p>The interactive playground requires JavaScript.</p>
                <p>Your impact: {{ $donatedAmount }} plastic bottles</p>
            </div>
        </noscript>
    </div>
</div>
