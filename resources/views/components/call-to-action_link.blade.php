@php
    $classes = 'rounded-md bg-primary-dark px-3 py-1 font-bold';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}> {{ $slot }} </a>
