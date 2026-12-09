@props(['steps', 'current'])

@php($currentIndex = array_search($current, $steps, true))
<ol class="step-progress" style="--step-count: {{ count($steps) }}" aria-label="Progress">
    @foreach ($steps as $index => $step)
        <li
            class="step-progress__item"
            aria-current="{{ $current === $step ? 'step' : 'false' }}"
            data-complete="{{ $currentIndex >= $index ? 'true' : 'false' }}"
        >
            <span>Step {{ $index + 1 }}</span>
            <span class="step-progress__bar" aria-hidden="true"></span>
        </li>
    @endforeach
</ol>
