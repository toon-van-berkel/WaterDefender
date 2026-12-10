@if (($mobile ?? false) === true)
    <li>
        <a class="navbar__link" href="{{ route('home') }}" wire:navigate>Home</a>
    </li>
@endif

<li>
    <a
        class="navbar__link"
        href="{{ route('about') }}"
        wire:navigate
        @if (request()->routeIs('about')) aria-current="page" @endif
        >About</a
    >
</li>
@if (Route::has('help'))
    <li>
        <a
            class="navbar__link"
            href="{{ route('help') }}"
            wire:navigate
            @if (request()->routeIs('help')) aria-current="page" @endif
            >Help</a
        >
    </li>
@endif
