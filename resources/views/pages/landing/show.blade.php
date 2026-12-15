<div class="home" style="--home-background: url('{{ asset('main-backgound.webp') }}')">
    <section class="home__hero" aria-labelledby="home-title">
        <div class="container">
            <div class="home__hero-content">
                <h1 id="home-title">Cleaner rivers.<br />Healthier oceans.</h1>

                <p>Water Defender brings people together to protect the rivers, lakes and oceans that connect us.</p>
                <p>We support practical work for cleaner waterways and make it clear how everyone can contribute.</p>

                <div class="home__actions">
                    <a class="button button--primary" href="{{ route('donations.create') }}"> Donate now </a>

                    <a class="button button--outline" href="#our-mission"> Our mission </a>
                </div>
            </div>
        </div>

        <x-svg.wave class="home__hero-wave" style="color: var(--surface-light)" aria-hidden="true" />
    </section>

    <section class="section home__mission" id="our-mission" aria-labelledby="mission-title">
        <div class="mission-layout container">
            <div class="mission-copy scroll-reveal">
                <p class="home__eyebrow">Our mission</p>
                <h2 id="mission-title">Working towards cleaner waterways.</h2>
                <p>Healthy waterways are essential to communities, wildlife and the future we share. Yet pollution and waste continue to put them under pressure.</p>
                <p>Water Defender helps turn concern into action by connecting supporters with work that cleans and protects our oceans and lakes. Every contribution helps make that work possible, and every supporter can choose how to be involved.</p>
                <a class="text-link link--wave" href="{{ route('about') }}">
                    <span>More about Water Defender</span>
                    <span class="link__arrow" aria-hidden="true">&rarr;</span>
                    <svg class="link__underline" viewBox="0 0 360 24" preserveAspectRatio="none" aria-hidden="true" focusable="false">
                        <defs>
                            <linearGradient class="link__gradient" x1="0" y1="0" x2="360" y2="0" gradientUnits="userSpaceOnUse">
                                <stop class="link__gradient-navy-start" offset="0%" />
                                <stop class="link__gradient-turquoise-start" offset="0%" />
                                <stop class="link__gradient-turquoise-end" offset="0%" />
                                <stop class="link__gradient-navy-end" offset="0%" />
                            </linearGradient>
                        </defs>
                        <path d="M0 12 H360" />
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
                <a class="button button--outline" href="{{ route('donations.create') }}">Support the mission</a>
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

    <section class="section home__choices" aria-labelledby="choices-title">
        <div class="container">
            <div class="home__choices-heading scroll-reveal">
                <p class="home__eyebrow">Your support. Your choices.</p>
                <h2 id="choices-title">Support Water Defender on your terms.</h2>
                <p>The supporter platform keeps your involvement organised, transparent and easy to manage as your connection to the mission grows.</p>
            </div>
            <div class="home__feature-rows scroll-reveal">
                <x-feature-row label="01" title="Manage your donations">
                    <x-slot:visual>
                        <div class="feature-row__visual feature-row__visual--image">
                            <img
                                src="{{ asset('images/manage-your-donations.png') }}"
                                alt="Preview of the donation management dashboard"
                                loading="lazy"
                                decoding="async"
                            />
                        </div>
                    </x-slot:visual>
                    Review and manage your contributions in one place, so you can stay informed and in control of your
                    support.
                </x-feature-row>

                <x-feature-row label="02" title="See your contribution" :reverse="true">
                    <x-slot:visual>
                        <div class="feature-row__visual feature-row__visual--playground">
                            <x-playground :donated-amount="3333" width="100%" height="360px" />
                        </div>
                    </x-slot:visual>
                    Make the role of your support easier to understand by seeing how individual contributions connect to
                    the wider mission.
                </x-feature-row>

                <x-feature-row label="03" title="Be part of the community">
                    <x-slot:visual>
                        <div class="feature-row__visual feature-row__visual--image">
                            <img
                                src="{{ asset('images/jar-boat-on-the-water.webp') }}"
                                alt="Open water and a boat representing the wider Water Defender community"
                                loading="lazy"
                            />
                        </div>
                    </x-slot:visual>
                    Stay connected to the people and purpose behind Water Defender as we work together towards cleaner
                    waterways.
                </x-feature-row>
            </div>
        </div>
    </section>

    <section class="home__account wave-section" style="--wave-color: var(--brand-dark)" aria-labelledby="account-title">
        <x-svg.wave class="wave-section__wave" aria-hidden="true" />
        <div class="home__account-content scroll-reveal container">
            <p class="home__eyebrow">Become a Water Defender.</p>
            <h2 id="account-title">Everyone is welcome on board.</h2>
            <p>A donation is not required to create an account. Everyone who cares about cleaner waterways is welcome, and you can choose how you want to get involved.</p>

            <div class="home__actions">
                @auth
                    <a
                        class="button button--primary"
                        href="{{ Route::has('dashboard') ? route('dashboard') : route('profile') }}"
                    >
                        My account
                    </a>
                @else
                    <a class="button button--primary" href="{{ route('register.show') }}"> Create an account </a>

                    <a class="button button--outline" href="{{ route('login.show') }}"> Log in </a>
                @endauth
            </div>
        </div>
    </section>
</div>
