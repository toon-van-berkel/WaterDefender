<footer class="footer">
    <x-svg.wave-with-bottles class="footer__bottle-wave" aria-hidden="true" />
    <div class="footer__container">
        <div class="footer__content">
            {{-- Branding --}}
            <div class="footer__brand">
                <a class="footer__logo-link" href="{{ route('home') }}" wire:navigate aria-label="Water Defender home">
                    <x-svg.full-logo class="footer__logo" aria-hidden="true" focusable="false" />
                </a>

                <p class="footer__tagline">Cleaner rivers. Healthier oceans.</p>

                <p class="footer__description">Together, we can protect our waterways and create a cleaner future for generations to come.</p>
            </div>

            {{-- Water Defender --}}
            <nav class="footer__navigation" aria-labelledby="footer-explore">
                <h2 class="footer__heading" id="footer-explore">Water Defender</h2>

                <ul class="footer__links">
                    <li>
                        <a href="{{ route('about') }}" wire:navigate>About us</a>
                    </li>
                    <li>
                        <a href="{{ route('home') }}#our-mission" wire:navigate>Our mission</a>
                    </li>
                    <li>
                        <a href="{{ route('home') }}#impact-title" wire:navigate>Our impact</a>
                    </li>
                    <li>
                        <a href="{{ route('home') }}#story-title" wire:navigate>Our community</a>
                    </li>
                </ul>
            </nav>

            {{-- Get involved --}}
            <nav class="footer__navigation" aria-labelledby="footer-involvement">
                <h2 class="footer__heading" id="footer-involvement">Get involved</h2>

                <ul class="footer__links">
                    <li>
                        <a href="{{ route('donations.create') }}" wire:navigate.hover>Make a donation</a>
                    </li>

                    <li>
                        <a href="{{ route('register.show') }}" wire:navigate.hover>Create an account</a>
                    </li>
                    <li>
                        <a href="{{ route('home') }}#choices-title" wire:navigate>Supporter platform</a>
                    </li>
                    <li>
                        <a href="{{ route('pages.support.faq') }}" wire:navigate>FAQ</a>
                    </li>
                    <li>
                        @auth
                            <a
                                href="{{ auth()->check() ? route('dashboard') : route('login.show') }}"
                                wire:navigate.hover
                                >Log in</a
                            >
                        @else
                            <a href="{{ route('login.show') }}" wire:navigate.hover>Log in</a>
                        @endauth
                    </li>
                </ul>
            </nav>
        </div>

        {{-- Bottom bar --}}
        <div class="footer__bottom">
            <small class="footer__copyright">&copy; {{ now()->year }} Water Defender. All rights reserved.</small>

            <div class="footer__socials" aria-label="Social media placeholders">
                <span class="footer__social-placeholder" aria-label="Instagram placeholder"
                    ><x-svg.overview aria-hidden="true"
                /></span>
                <span class="footer__social-placeholder" aria-label="Facebook placeholder"
                    ><x-svg.person aria-hidden="true"
                /></span>
                <span class="footer__social-placeholder" aria-label="LinkedIn placeholder"
                    ><x-svg.hand-heart aria-hidden="true"
                /></span>
                <span class="footer__social-placeholder" aria-label="YouTube placeholder"
                    ><x-svg.wallet aria-hidden="true"
                /></span>
            </div>

            <a class="footer__back-to-top" href="#main-content">
                <span>Back to top</span>
                <span aria-hidden="true">↑</span>
            </a>
        </div>
    </div>
</footer>
