<nav
    class="navbar {{ request()->routeIs('home') ? 'navbar--home' : '' }} {{ $showWave ? '' : 'navbar--solid' }}"
    :class="{ 'navbar--mobile-open': mobileNavigationOpen }"
    aria-label="Main navigation"
>
    <div class="navbar__notice">
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false">
            <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2" />
            <path d="M12 11v5m0-8v.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
        </svg>
        <span>WaterDefender is a fictional educational project. No real donations are processed.</span>
    </div>
    @if ($showWave)
        <div class="navbar__background" aria-hidden="true">
            <x-svg.wave
                class="layout-wave navbar__wave"
                view-box="0 0 1440 32"
                path="M0 0 H1440 V16 Q1260 -4 1080 16 T720 16 T360 16 T0 16 Z"
            />
        </div>
    @endif
    <div class="navbar__container">
        <button
            class="navbar__menu-button"
            type="button"
            aria-controls="mobile-navigation"
            :aria-expanded="mobileNavigationOpen.toString()"
            :aria-label="mobileNavigationOpen ? 'Close navigation' : 'Open navigation'"
            x-ref="mobileNavigationTrigger"
            @click="mobileNavigationOpen ? closeMobileNavigation() : openMobileNavigation()"
        >
            <span x-show="!mobileNavigationOpen" aria-hidden="true">☰</span>
            <span x-show="mobileNavigationOpen" aria-hidden="true">×</span>
        </button>

        <a
            class="navbar__brand"
            href="{{ route('home') }}"
            wire:navigate
            aria-label="Water Defender home"
            :inert="mobileNavigationOpen"
        >
            <x-svg.full-logo class="navbar__logo" aria-hidden="true" focusable="false" />
        </a>

        <ul class="navbar__links" :inert="mobileNavigationOpen">
            @include('components.layout.public-navigation-links')
        </ul>

        <div id="mobile-navigation" class="navbar__mobile-menu" x-show="mobileNavigationOpen" x-transition>
            <nav aria-label="Mobile navigation">
                <div class="navbar__mobile-navigation">
                    <p>Navigation</p>
                    <ul class="navbar__mobile-links">
                        @include('components.layout.public-navigation-links', ['mobile' => true])
                    </ul>
                    @auth
                        <div class="navbar__mobile-dashboard">
                            <p>Dashboard</p>
                            @include('components.layout.dashboard-navigation', ['idPrefix' => 'mobile', 'showIcons' => true])
                        </div>
                    @else
                        <div class="navbar__mobile-account">
                            <p>Account</p>
                            <a class="navbar__mobile-account-link" href="{{ route('login.show') }}" wire:navigate.hover
                                >Log in</a
                            >
                            <a
                                class="navbar__mobile-account-link"
                                href="{{ route('register.show') }}"
                                wire:navigate.hover
                                >Create an account</a
                            >
                        </div>
                    @endauth
                </div>
                <div class="navbar__mobile-actions">
                    <a class="cta-button navbar__mobile-cta" href="{{ route('donations.create') }}" wire:navigate.hover
                        >Donate now</a
                    >
                    @auth
                        <form action="{{ url('/logout') }}" method="POST">
                            @csrf
                            <button class="main-button sidebar-footer__button" type="submit">Log out</button>
                        </form>
                    @endauth
                </div>
            </nav>
        </div>

        <ul class="navbar__actions" :inert="mobileNavigationOpen">
            <li>
                <a class="cta-button" href="{{ route('donations.create') }}" wire:navigate.hover> Donate now </a>
            </li>

            <li>
                @auth
                    <a class="navbar__link" href="{{ route('dashboard') }}" wire:navigate.hover> My account </a>
                @else
                    <a class="navbar__link" href="{{ route('login.show') }}" wire:navigate.hover> Log in </a>
                @endauth
            </li>
        </ul>
    </div>
</nav>
