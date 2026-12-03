<footer class="footer">
    <div class="footer__container">
        <div class="footer__content">
            {{-- Branding --}}
            <div class="footer__brand">
                <a class="footer__logo-link" href="{{ route('home') }}" aria-label="Water Defender home">
                    <x-svg.full-logo class="footer__logo" aria-hidden="true" focusable="false" />
                </a>

                <p class="footer__tagline">Cleaner rivers. Healthier oceans.</p>

                <p class="footer__description">Together, we can protect our waterways and create a cleaner future for generations to come.</p>
            </div>

            {{-- Explore --}}
            <nav class="footer__navigation" aria-labelledby="footer-explore">
                <h2 class="footer__heading" id="footer-explore">Explore</h2>

                <ul class="footer__links">
                    <li>
                        <a href="{{ route('home') }}">Home</a>
                    </li>
                    <li>
                        <a href="{{ route('about') }}">About us</a>
                    </li>
                    <li>
                        <a href="{{ route('home') }}#our-mission"> Our mission </a>
                    </li>
                </ul>
            </nav>

            {{-- Get involved --}}
            <nav class="footer__navigation" aria-labelledby="footer-involvement">
                <h2 class="footer__heading" id="footer-involvement">Get involved</h2>

                <ul class="footer__links">
                    <li>
                        <a href="{{ route('donations.create') }}"> Donate </a>
                    </li>

                    @guest
                        <li>
                            <a href="{{ route('register.show') }}"> Create an account </a>
                        </li>
                    @endguest
                </ul>
            </nav>

            {{-- Self-service help --}}
            <nav class="footer__navigation" aria-labelledby="footer-help">
                <h2 class="footer__heading" id="footer-help">Help</h2>

                <ul class="footer__links">
                    @if (Route::has('help'))
                        <li>
                            <a href="{{ route('help') }}"> Help centre </a>
                        </li>
                    @endif

                    @if (Route::has('faq'))
                        <li>
                            <a href="{{ route('faq') }}"> Frequently asked questions </a>
                        </li>
                    @endif

                    <li>
                        @auth
                            <a href="{{ Route::has('dashboard') ? route('dashboard') : route('profile') }}">
                                Your account
                            </a>
                        @else
                            <a href="{{ route('login.show') }}"> Log in to your account </a>
                        @endauth
                    </li>
                </ul>
            </nav>
        </div>

        {{-- Bottom bar --}}
        <div class="footer__bottom">
            <small class="footer__copyright"> &copy; {{ now()->year }} Water Defender. All rights reserved. </small>

            <ul class="footer__legal">
                @if (Route::has('privacy'))
                    <li>
                        <a href="{{ route('privacy') }}">Privacy</a>
                    </li>
                @endif

                @if (Route::has('cookies'))
                    <li>
                        <a href="{{ route('cookies') }}">Cookies</a>
                    </li>
                @endif

                @if (Route::has('terms'))
                    <li>
                        <a href="{{ route('terms') }}">Terms</a>
                    </li>
                @endif
            </ul>
        </div>
    </div>
</footer>
