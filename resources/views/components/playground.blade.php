@props(['donatedAmount', 'example' => false])

@php
    $objects = config('donation-impact.objects');
    $kilograms = \App\Support\DonationImpact::kilogramsForBottles((int) $donatedAmount);
    $remaining = (int) $donatedAmount;
    $discovered = [];
    foreach (collect($objects)->sortByDesc('bottles') as $id => $object) {
        $quantity = intdiv($remaining, $object['bottles']);
        if ($quantity > 0) {
            $discovered[$id] = $object;
            $remaining %= $object['bottles'];
        }
    }
    $discovered = array_reverse($discovered, true);
@endphp

<section class="impact-playground" aria-label="Ocean impact">
    <div class="impact-playground__layout">
        <header class="impact-playground__summary">
            @if ($example)
                <p class="impact-playground__eyebrow">Example contribution</p>
            @endif
            <h2 class="impact-playground__title">
                {{
                    $example
                        ? 'Example ocean impact'
                        : 'Your ocean impact'
                }}
            </h2>
            <dl class="impact-playground__metrics">
                <div>
                    <dt>Bottle equivalents</dt>
                    <dd>{{ number_format($donatedAmount) }}</dd>
                </div>
                <div>
                    <dt>Plastic equivalent</dt>
                    <dd>{{ number_format($kilograms, 2) }} <span>kg</span></dd>
                </div>
            </dl>
        </header>

        <div class="playground-wrapper impact-playground__experience">
            @if ($donatedAmount > 0)
                <div class="impact-playground__scene">
                    <div
                        id="playground"
                        role="region"
                        tabindex="-1"
                        aria-label="Interactive playground showing illustrative bottle equivalents"
                        aria-describedby="playground-instructions"
                        data-donated-amount="{{ $donatedAmount }}"
                        data-impact-objects="{{ json_encode($discovered) }}"
                        wire:ignore
                    ></div>
                    <div class="impact-playground__preview">
                        <div class="impact-playground__preview-sprites" aria-hidden="true">
                            @foreach (array_slice($discovered, 0, 4, true) as $id => $object)
                                <span
                                    class="impact-playground__sprite"
                                    style="--sprite-size: {{ $object['visual_size'] }}px"
                                >
                                    {!!
                                        file_get_contents(
                                            resource_path("js/components/playground/assets/svg/{$id}.svg"),
                                        )
                                    !!}
                                </span>
                            @endforeach
                        </div>
                        <x-button
                            variant="cta"
                            class="playground-play"
                            type="button"
                            data-playground-start
                            aria-controls="playground"
                        >
                            See your personal environmental impact
                        </x-button>
                    </div>
                </div>
                <p class="playground-hint" id="playground-instructions" hidden>Drag objects to move them. With the playground focused, use Page Up or Page Down to select an object and the arrow keys to move it. × labels show grouped objects.</p>
                <p class="sr-only" role="status" data-playground-status></p>
                <x-button variant="ex" size="sm" class="playground-stop" type="button" data-playground-stop>
                    Close playground
                </x-button>
            @else
                <div class="impact-playground__empty">
                    <h3>Your impact starts here</h3>
                    <p>Your bottle equivalents will appear here after your first contribution.</p>
                    <x-button variant="cta" :href="route('donations.create')">Make a donation</x-button>
                </div>
            @endif
        </div>

        <section class="impact-playground__guide" aria-labelledby="impact-guide-title">
            <h2 id="impact-guide-title" class="impact-playground__subtitle">Out of the ocean with your help</h2>
            <p class="impact-playground__description">Objects illustrate bottle equivalents. They do not represent literal quantities of recovered objects.</p>
            <x-playground-information :objects="$discovered" class="impact-playground__guide-information" />
            @if ($discovered !== [])
                <div class="impact-playground__guide-heading" aria-hidden="true">
                    <span>Object</span><span>Bottle equivalents</span>
                </div>
                <ul class="impact-playground__rows">
                    @foreach ($discovered as $id => $object)
                        <li>
                            <button
                                type="button"
                                class="impact-playground__object"
                                aria-pressed="false"
                                data-impact-object="{{ $id }}"
                                data-name="{{ $object['name'] }}"
                                data-fact="{{ $object['fact'] }}"
                                data-bottles="{{ number_format($object['bottles']) }}"
                            >
                                <span class="impact-playground__object-name">
                                    <span
                                        class="impact-playground__sprite"
                                        style="--sprite-size: {{ $object['visual_size'] }}px"
                                        aria-hidden="true"
                                    >
                                        {!!
                                            file_get_contents(
                                                resource_path("js/components/playground/assets/svg/{$id}.svg"),
                                            )
                                        !!}
                                    </span>
                                    {{ $object['name'] }}
                                </span>
                                <span class="impact-playground__number">{{ number_format($object['bottles']) }}</span>
                            </button>
                            <noscript><p>{{ $object['fact'] }}</p></noscript>
                        </li>
                    @endforeach
                </ul>
            @endif
            @if (count($discovered) < count($objects))
                <p class="impact-playground__discovery-hint">More objects to discover as your impact grows...</p>
            @endif
        </section>
    </div>
</section>
