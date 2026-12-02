<main class="text-body text-black">
    {{-- Hero --}}
    <section
        class="relative bg-prussian-blue bg-cover bg-center px-6 py-24 text-center text-white"
        style="background-image: url('https://static.ocean.org/oceanorg/2024/08/2024_EIF-Cleanup-June-23_JLE-816x543.jpg')"
    >
        {{-- dark overlay so the white text stays readable on the photo --}}
        <div class="absolute inset-0 bg-black/60"></div>

        <div class="relative mx-auto max-w-3xl">
            <h1 class="text-h2 font-bold sm:text-h1">About Us</h1>
            <h2 class="mt-4 text-h3 font-semibold text-prussian-blue">Protecting Our Waters, One Donation at a Time</h2>

            <p class="mt-6">At Water Defender, we believe that clean oceans and lakes are essential for a healthy planet. Unfortunately, pollution, plastic waste and other harmful materials continue to threaten our waters and the wildlife that depends on them.</p>

            <p class="mt-4">Our mission is to help create cleaner oceans and lakes by making it easier for people to support water-cleaning projects through donations.</p>
        </div>
    </section>

    <div class="mx-auto max-w-3xl space-y-12 px-6 py-12">
        {{-- What we do --}}
        <section x-data="{ shown: false }" x-intersect.once="shown = true" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="transition duration-700 ease-out">
            <h2 class="text-h3 font-bold text-dark-turquoise sm:text-h2">What We Do</h2>

            <p class="mt-4">Water Defender provides a simple and transparent donation platform where supporters can contribute to projects that help clean our oceans and lakes.</p>

            <p class="mt-4">We make it easy to:</p>

            <ul class="mt-4 grid gap-4 sm:grid-cols-2">
                <li class="rounded-xl border-l-4 border-dark-turquoise bg-white p-4 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-prussian-blue hover:bg-prussian-blue/10 hover:shadow-lg">
                    <strong class="block text-prussian-blue">Donate easily</strong>
                    <span class="text-caption">Support water-cleaning projects through a simple donation system.</span>
                </li>
                <li class="rounded-xl border-l-4 border-dark-turquoise bg-white p-4 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-prussian-blue hover:bg-prussian-blue/10 hover:shadow-lg">
                    <strong class="block text-prussian-blue">Follow projects</strong>
                    <span class="text-caption">Get an overview of ongoing and completed cleanup projects.</span>
                </li>
                <li class="rounded-xl border-l-4 border-dark-turquoise bg-white p-4 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-prussian-blue hover:bg-prussian-blue/10 hover:shadow-lg">
                    <strong class="block text-prussian-blue">See the impact</strong>
                    <span class="text-caption">Understand how donations contribute to protecting our waters.</span>
                </li>
                <li class="rounded-xl border-l-4 border-dark-turquoise bg-white p-4 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-prussian-blue hover:bg-prussian-blue/10 hover:shadow-lg">
                    <strong class="block text-prussian-blue">Stay informed</strong>
                    <span class="text-caption">Keep up with the progress and results of supported projects.</span>
                </li>
            </ul>
        </section>

        {{-- How donations help --}}
        <section x-data="{ shown: false }" x-intersect.once="shown = true" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="transition duration-700 ease-out">
            <h2 class="text-h3 font-bold text-dark-turquoise">How your Donations Make a Difference</h2>

            <p class="mt-4">Every donation helps support projects dedicated to cleaning and protecting our oceans and lakes.</p>
            <p class="mt-4">Donations can contribute to:</p>

            <ul class="mt-4 list-disc space-y-2 pl-6 marker:text-dark-turquoise">
                <li><strong class="text-dark-turquoise">Cleanup equipment:</strong> Supporting the tools and materials needed for cleanup activities.</li>
                <li><strong class="text-dark-turquoise">Cleanup activities:</strong> Removing plastic, waste and other pollutants from our waters.</li>
                <li><strong class="text-dark-turquoise">Environmental protection:</strong> Helping projects protect aquatic wildlife and natural habitats.</li>
            </ul>

            <p class="mt-4">We believe in transparency. That's why we want our supporters to have access to an overview of the projects they help fund and the progress being made.</p>
            <p class="mt-4">Your contribution helps turn small actions into meaningful environmental change.</p>
        </section>

        {{-- Transparency --}}
        <section x-data="{ shown: false }" x-intersect.once="shown = true" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="rounded-xl bg-heather/30 p-6 transition duration-700 ease-out">
            <h2 class="text-h3 font-bold text-dark-turquoise">Transparency Matters</h2>

            <p class="mt-4">We believe supporters deserve to know where their contributions go. That's why we aim to provide a clear overview of our projects and the impact they make.</p>

            <p class="mt-4">Every donation represents an opportunity to make a difference, and we want our supporters to feel confident about the positive change they help create.</p>
        </section>

        {{-- Call to action --}}
        <section x-data="{ shown: false }" x-intersect.once="shown = true" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="rounded-xl bg-prussian-blue p-8 text-center text-white transition duration-700 ease-out">
            <h2 class="text-h3 font-bold sm:text-h2">Join Us in Making a Difference</h2>

            <p class="mt-4">Protecting our oceans and lakes is a shared responsibility. Whether you make a small donation or contribute regularly, your support helps move us closer to a cleaner and healthier environment.</p>

            <p class="mt-4 text-dark-turquoise">Together, we can make a difference.</p>

            <a href="/donate" class="mt-8 inline-block rounded-full bg-dark-turquoise px-8 py-3 text-cta font-bold text-prussian-blue transition hover:bg-white">
                Donate today
            </a>
        </section>
    </div>
</main>
