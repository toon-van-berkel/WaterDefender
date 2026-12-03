<nav class="navbar {{ request()->routeIs('home') ? 'navbar--home' : '' }}" aria-label="Main navigation">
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

            <li>
                <a class="navbar__donate" href="{{ route('donations.create') }}">
                    Donate now

                    <svg
                        width="18"
                        height="18"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                        focusable="false"
                    >
                        <path d="M5 12h14M12 5l7 7-7 7" />
                    </svg>
                </a>
            </li>
        </ul>
    </div>
</nav>
