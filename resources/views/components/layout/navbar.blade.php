<nav
    class="navbar {{ request()->routeIs('home') ? 'navbar--home' : '' }} {{ $showWave ? '' : 'navbar--solid' }}"
    aria-label="Main navigation"
>
    @if ($showWave)
        <div class="navbar__background" aria-hidden="true">
            <x-svg.wave class="layout-wave navbar__wave" />
        </div>
    @endif
    <div class="navbar__container">
        <a class="navbar__brand" href="{{ route('home') }}" aria-label="Water Defender home">
            <x-svg.full-logo class="navbar__logo" aria-hidden="true" focusable="false" />
        </a>

        <ul class="navbar__links">
            <li>
                <a
                    class="navbar__link"
                    href="{{ route('about') }}"
                    @if (request()->routeIs('about'))
                        aria-current="page"
                    @endif
                >
                    About
                </a>
            </li>

            @if (Route::has('help'))
                <li>
                    <a
                        class="navbar__link"
                        href="{{ route('help') }}"
                        @if (request()->routeIs('help'))
                            aria-current="page"
                        @endif
                    >
                        Help
                    </a>
                </li>
            @endif
        </ul>

        <ul class="navbar__actions">
            <li>
                <a class="button button--primary" href="{{ route('donations.create') }}"> Donate now </a>
            </li>

            <li>
                @auth
                    <a
                        class="navbar__link"
                        href="{{ Route::has('dashboard') ? route('dashboard') : route('profile') }}"
                    >
                        My account
                    </a>
                @else
                    <a class="navbar__link" href="{{ route('login.show') }}"> Log in </a>
                @endauth
            </li>
        </ul>
    </div>
</nav>
