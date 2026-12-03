<div class="home" style="--home-background: url('{{ asset('main-backgound.png') }}')">
    <section class="home__hero" aria-labelledby="home-title">
        <div class="home__container">
            <div class="home__hero-content">
                <h1 id="home-title">Cleaner rivers.<br />Healthier oceans.</h1>

                <p>Together, we can protect our waterways and create a cleaner future for generations to come.</p>

                <p>Every contribution matters. At Water Defender, we want to bring people closer to the cause they support and make the difference they can make visible.</p>

                <div class="home__actions">
                    <a class="home__button home__button--primary" href="{{ route('donations.create') }}">
                        Donate now
                    </a>

                    <a class="home__button home__button--outline" href="#our-mission"> Our mission </a>
                </div>
            </div>
        </div>
    </section>

    <section class="home__mission" id="our-mission" aria-labelledby="mission-title">
        <div class="home__container home__split">
            <div class="home__section-intro">
                <p class="home__eyebrow">Our mission</p>
                <h2 id="mission-title">Working towards cleaner waterways.</h2>
            </div>
            <div class="home__section-body">
                <p>Plastic waste does not belong in our rivers and oceans. Protecting our waterways is a shared responsibility that requires action, commitment and long-term involvement.</p>

                <p>Our mission is to contribute to the removal of plastic waste from rivers and oceans. We believe that everyone should have the opportunity to contribute to a cleaner environment, regardless of how much they can give.</p>

                <p>By bringing people together and making the impact of their support visible, we aim to build a lasting connection between our supporters and the work they help make possible.</p>

                <a class="home__text-link" href="{{ route('about') }}">
                    More about Water Defender
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </div>
    </section>

    <section class="home__impact" aria-labelledby="impact-title">
        <div class="home__container home__impact-layout">
            <div class="home__impact-heading">
                <p class="home__eyebrow">Your impact matters.</p>
                <h2 id="impact-title">Understand the difference you make.</h2>
            </div>
            <div class="home__impact-copy">
                <p>A donation should be more than a financial transaction. It should represent a contribution to something meaningful.</p>
                <p>We believe that supporters deserve to understand where their contributions go and what they help achieve. Making environmental impact visible creates a stronger connection between the people who support our mission and the results they contribute to.</p>
                <p>Our supporter platform is designed to make that impact easier to understand, both on a personal level and as part of a shared effort towards cleaner waterways.</p>
            </div>
        </div>
    </section>

    <section class="home__choices" aria-labelledby="choices-title">
        <div class="home__container">
            <div class="home__choices-heading">
                <p class="home__eyebrow">Your support. Your choices.</p>
                <h2 id="choices-title">Support Water Defender on your terms.</h2>
                <p>Supporting Water Defender should be simple. Our goal is to give you the information and tools you need to manage your support independently, without unnecessary barriers.</p>
            </div>
            <div class="home__choice-grid">
                <div class="home__choice">
                    <h3>Manage your donations</h3>
                    <p>Stay in control of your contributions. Whether you want to change your donation amount, pause your recurring donation or stop donating, the choice should always be yours.</p>
                </div>
                <div class="home__choice">
                    <h3>Access your information</h3>
                    <p>Keep your donation history, receipts and personal information together in one place. Find the information you need without having to contact a support employee.</p>
                </div>
                <div class="home__choice">
                    <h3>Make it personal</h3>
                    <p>Your account is your own space within Water Defender. Manage your personal information, preferences and contributions in a way that suits you.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="home__account" aria-labelledby="account-title">
        <div class="home__container home__account-content">
            <p class="home__eyebrow">Become a Water Defender.</p>
            <h2 id="account-title">Everyone is welcome on board.</h2>
            <p>You do not need to make a donation to become part of Water Defender.</p>
            <p>Whether you are already a supporter, considering your first contribution or simply interested in our mission, you are welcome to create an account.</p>
            <p>Discover how you can get involved, stay connected and decide for yourself how you want to contribute to cleaner rivers and healthier oceans.</p>

            <div class="home__actions">
                @auth
                    <a
                        class="home__button home__button--primary"
                        href="{{ Route::has('dashboard') ? route('dashboard') : route('profile') }}"
                    >
                        My account
                    </a>
                @else
                    <a class="home__button home__button--primary" href="{{ route('register.show') }}">
                        Create an account
                    </a>

                    <a class="home__button home__button--outline" href="{{ route('login.show') }}"> Log in </a>
                @endauth
            </div>
        </div>
</div>
</section>
</div>
