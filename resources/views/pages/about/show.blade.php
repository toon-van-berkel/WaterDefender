<main class="about">
    <x-site-hero
        class="about__hero"
        background="{{ asset('images/on-the-water-sailing-new-25.webp') }}"
        title-id="about-title"
    >
        <x-slot:title>
            Cleaner waterways start with people who care.
        </x-slot:title>
        <x-slot:description>
            <p>Water Defender brings people together to protect the rivers, lakes and oceans that connect us.</p>
        </x-slot:description>
    </x-site-hero>

    <section class="section about__intro-section" aria-labelledby="why-title">
        <div class="about__intro container">
            <div class="about__intro-copy scroll-reveal">
                <p class="home__eyebrow">Why we’re here</p>
                <h2 id="why-title">Working towards cleaner waterways.</h2>
                <p>Healthy waterways are essential to communities, wildlife and the future we share. Pollution and waste continue to put them under pressure, but protecting them is work we can do together.</p>
                <p>Water Defender helps turn concern into action by connecting supporters with practical work that cleans and protects our waters.</p>
            </div>
            <x-image-gallery
                class="scroll-reveal"
                left-image="{{ asset('images/our-mission-left-25.webp') }}"
                top-image="{{ asset('images/jar-boat-on-the-water-25.webp') }}"
                bottom-image="{{ asset('images/sailcom-sail-boat-25.webp') }}"
                label="People and boats working on the water"
            />
        </div>
    </section>

    <section class="section about__story" id="how-we-work" aria-labelledby="how-title">
        <div class="container">
            <div class="about__section-heading scroll-reveal">
                <p class="home__eyebrow">How we work</p>
                <h2 id="how-title">Close to the water. Clear about the work.</h2>
                <p>We keep the mission practical: support people doing the work, make participation easy, and share what we learn as the community grows.</p>
            </div>
            <div class="editorial-grid grid--three scroll-reveal grid">
                <x-editorial-card
                    href="#how-we-work"
                    image="{{ asset('images/on-the-water-sailing-new-25.webp') }}"
                    image-alt="Water Defender team working from a rescue boat"
                    title="On the water"
                    action="Our approach"
                    >We stay close to the waterways we want to protect, turning care into practical
                    action.</x-editorial-card
                >
                <x-editorial-card
                    href="#principles-title"
                    image="{{ asset('images/on-the-water-sailing-25.webp') }}"
                    image-alt="A group of young sailors working together on open water"
                    title="Our community"
                    action="People make it possible"
                    >Supporters, volunteers and people on the water make the shared effort possible.</x-editorial-card
                >
                <x-editorial-card
                    href="#why-title"
                    image="{{ asset('images/why-it-matters-waterfront-25.webp') }}"
                    image-alt="Open water seen from above with a boat in the distance"
                    title="Why it matters"
                    action="The bigger picture"
                    >Cleaner waterways support life, communities and the future we share.</x-editorial-card
                >
            </div>
        </div>
    </section>

    <section class="about__principles section" aria-labelledby="principles-title">
        <div class="container">
            <div class="about__principles-heading scroll-reveal">
                <p class="home__eyebrow">What guides us</p>
                <h2 id="principles-title">Support should feel useful, clear and shared.</h2>
            </div>
            <div class="about__principles-grid grid--three scroll-reveal grid">
                <article>
                    <span>01</span>
                    <h3>Practical action</h3>
                    <p>We bring people and resources closer to the waterways that need care.</p>
                </article>
                <article>
                    <span>02</span>
                    <h3>Clear involvement</h3>
                    <p>We want supporters to understand how their involvement fits into the wider effort.</p>
                </article>
                <article>
                    <span>03</span>
                    <h3>Long-term care</h3>
                    <p>Cleaner waterways take time. We are building a community that stays involved.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="section about__cta" aria-labelledby="join-title">
        <div class="about__cta-content scroll-reveal container">
            <p class="home__eyebrow">Join the effort</p>
            <h2 id="join-title">Everyone is welcome on board.</h2>
            <p>You do not need to donate to be part of Water Defender. Choose how you want to get involved.</p>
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
</main>
