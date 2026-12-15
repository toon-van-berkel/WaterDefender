@props(['activeIndex' => 0])

<div class="multi-step" x-data="multiStep">
    <div class="multi-step__viewport" x-ref="viewport">
        <div class="multi-step__track" x-ref="track" style="transform: translateX(-{{ $activeIndex * 100 }}%)">
            {{ $slot }}
        </div>
    </div>
</div>
