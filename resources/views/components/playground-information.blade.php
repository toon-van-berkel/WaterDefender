@props(['objects'])

<div {{ $attributes->class(['impact-playground__information']) }}>
    <div class="impact-playground__information-content" aria-live="polite" aria-atomic="true">
        <p class="impact-playground__information-title" data-impact-title>Object information</p>
        <p data-impact-fact>{{
            $objects
                ? 'Select an object in the guide or playground to learn about ocean waste.'
                : 'Object information will appear as your impact grows.'
        }}</p>
    </div>
    @foreach ($objects as $object)
        <div class="impact-playground__information-sizer" aria-hidden="true">
            <p class="impact-playground__information-title">{{ $object['name'] }} · {{ number_format($object['bottles']) }} bottle equivalents</p>
            <p>{{ $object['fact'] }}</p>
        </div>
    @endforeach
</div>
