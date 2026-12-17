<div class="home">
    <x-site-hero class="home__hero" background="{{ asset('main-backgound.webp') }}" title-id="home-title">
        <x-slot:title>
            Cleaner rivers.<br />Healthier oceans.
        </x-slot:title>
        <x-slot:description>
            <p>Water Defender brings people together to protect the rivers, lakes and oceans that connect us.</p>
            <p>We support practical work for cleaner waterways and make it clear how everyone can contribute.</p>
        </x-slot:description>
        <x-slot:actions>
            <a class="cta-button" href="{{ route('donations.create') }}" wire:navigate.hover>Donate now</a>
            <a class="main-button" href="#our-mission">Our mission</a>
        </x-slot:actions>
    </x-site-hero>

    <section class="section home__mission" id="our-mission" aria-labelledby="mission-title">
        <div class="mission-layout container">
            <div class="mission-copy scroll-reveal">
                <p class="home__eyebrow">Our mission</p>
                <h2 id="mission-title">Working towards cleaner waterways.</h2>
                <p>Healthy waterways are essential to communities, wildlife and the future we share. Yet pollution and waste continue to put them under pressure.</p>
                <p>Water Defender helps turn concern into action by connecting supporters with work that cleans and protects our oceans and lakes. Every contribution helps make that work possible, and every supporter can choose how to be involved.</p>
                <a class="text-link link--wave" href="{{ route('about') }}" wire:navigate>
                    <span>More about Water Defender</span>
                    <span class="link__arrow" aria-hidden="true">&rarr;</span>
                    <svg class="link__underline" viewBox="0 0 360 24" preserveAspectRatio="none" aria-hidden="true" focusable="false">
                        <path d="M0 12 H360" />
                        <path class="link__underline-wave" d="M-110 12 C-55 12 -55 7.5 0 12 S55 16.5 110 12" />
                    </svg>
                </a>
            </div>
            <x-image-gallery
                class="scroll-reveal"
                left-image="{{ asset('images/our-mission-left.webp') }}"
                top-image="{{ asset('images/jar-boat-on-the-water.webp') }}"
                bottom-image="{{ asset('images/sailcom-sail-boat.webp') }}"
                label="Photographs illustrating our mission"
            />
        </div>
    </section>

    <section class="section home__story" aria-labelledby="story-title">
        <div class="container">
            <div class="home__story-intro scroll-reveal">
                <p class="home__eyebrow">Who we are</p>
                <h2 id="story-title">Built around action on the water.</h2>
                <p>Water Defender brings practical work, a committed community and long-term care together for cleaner waterways.</p>
            </div>

            <div class="editorial-grid grid--three scroll-reveal grid">
                <x-editorial-card
                    class="editorial-card--water"
                    href="{{ route('about') }}"
                    image="{{ asset('images/on-the-water-sailing-new-25.webp') }}"
                    image-alt="Water Defender team working from a rescue boat with a Dutch flag"
                    title="On the water"
                    action="Our approach"
                    image-position="left center"
                    brightness="1.05"
                    contrast="1.03"
                >
                    We stay close to the waterways we want to protect, turning care into practical action on the water.
                </x-editorial-card>

                <x-editorial-card
                    class="editorial-card--community"
                    href="{{ route('about') }}"
                    image="{{ asset('images/on-the-water-sailing-25.webp') }}"
                    image-alt="A group of young sailors working together on open water"
                    title="Our community"
                    action="Meet the community"
                    image-position="right center"
                    brightness="1.08"
                    contrast="1.03"
                >
                    Supporters, volunteers and people on the water make the shared effort behind Water Defender
                    possible.
                </x-editorial-card>

                <x-editorial-card
                    href="{{ route('about') }}"
                    image="{{ asset('images/why-it-matters-waterfront-25.webp') }}"
                    image-alt="Open water seen from above with a boat in the distance"
                    title="Why it matters"
                    action="Why waterways matter"
                >
                    Cleaner waterways support life, communities and the future we share. Protecting them is work for the
                    long term.
                </x-editorial-card>
            </div>
        </div>
    </section>

    @php
        $impactStatistics = app()->environment('local')
            ? [
                ['value' => '12,500', 'label' => 'Bottles recovered'],
                ['value' => '840', 'label' => 'Supporters'],
                ['value' => '€24,500', 'label' => 'Total donations'],
            ]
            : [];
    @endphp

    <section
        class="home__impact"
        style="--impact-background: url('{{ asset('images/impact-sailing.jpg') }}')"
        aria-labelledby="impact-title"
    >
        <x-svg.wave
            class="home__impact-wave home__impact-wave--top"
            style="color: var(--surface-light)"
            aria-hidden="true"
        />
        <div class="home__impact-layout container">
            <div class="home__impact-heading scroll-reveal">
                <p class="home__eyebrow">Your impact matters.</p>
                <h2 id="impact-title">Understand the difference you make.</h2>
                <p>Support should come with clarity. We want supporters to understand where their involvement fits into the wider effort to protect waterways.</p>
                <p>As project data becomes available, this overview will show the environmental results made possible by the Water Defender community.</p>
                <a class="cta-button" href="{{ route('donations.create') }}" wire:navigate.hover>Support the mission</a>
            </div>
            <x-statistics-list
                class="scroll-reveal"
                :statistics="$impactStatistics"
                label="Local development impact statistics"
            />
        </div>
        <x-svg.wave
            class="home__impact-wave home__impact-wave--bottom"
            style="color: var(--surface-light)"
            aria-hidden="true"
        />
    </section>

    <section class="section about__cta" aria-labelledby="join-title">
        <div class="about__cta-content scroll-reveal container">
            <p class="home__eyebrow">Become a Water Defender.</p>
            <h2 id="account-title">Everyone is welcome on board.</h2>
            <p>A donation is not required to create an account. Everyone who cares about cleaner waterways is welcome, and you can choose how you want to get involved.</p>
            <div class="home__actions">
                @auth
                    <a
                        class="cta-button"
                        href="{{ auth()->check() ? route('dashboard') : route('login.show') }}"
                        wire:navigate.hover
                    >
                        My account
                    </a>
                @else
                    <a class="blank-button" href="{{ route('register.show') }}" wire:navigate.hover
                        >Create an account</a
                    >

                    <a class="cta-button" href="{{ route('login.show') }}" wire:navigate.hover>Log in</a>
                @endauth
            </div>
        </div>
    </section>
</div>
