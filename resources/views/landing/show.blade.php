<div>
    <header class="-mt-18 grid max-h-screen grid-cols-2 grid-rows-5">
        <img
            class="col-span-2 col-start-1 row-span-5 row-start-1 h-full max-h-screen w-full object-cover"
            src="main-backgound.png"
        />
        <div class="col-span-2 col-start-1 row-span-3 row-start-2 m-auto w-5/6 text-white lg:w-4xl">
            <div class="flex w-4/5 flex-col sm:w-2/5 lg:w-1/3">
                <h1 class="text-3xl font-bold lg:text-4xl">Cleaner rivers.</h1>
                <h1 class="text-3xl font-bold lg:text-4xl">Healthier oceans.</h1>
                <p class="text-lg lg:text-lg">Together, we can protect our waterways and create a cleaner future for generations to come.</p>
                <div class="mt-2 flex flex-col gap-2 sm:flex-row">
                    <x-call-to-action_link
                        class="text-primary-dark border-primary-dark border-2 bg-white"
                        href="#our-mission"
                        >Our mission</x-call-to-action_link
                    >
                    <x-call-to-action_link
                        class="border-2 border-white text-white"
                        href="{{ route('donations.create') }}"
                        >Donate now</x-call-to-action_link
                    >
                </div>
            </div>
        </div>
        <!-- Curved top to the section beneeth the header -->
        <div
            class="squircle col-span-2 col-start-1 row-span-3 row-start-5 mt-auto h-8 w-full rounded-t-4xl bg-white"
        ></div>
    </header>

    <section class="w-full scroll-mt-20" id="our-mission">
        <div class="m-auto mt-4 h-64 w-5/6 lg:mt-8 lg:w-4xl">
            <h2 class="text-primary-dark text-xl font-bold lg:text-2xl">Our mission</h2>
            <p></p>
        </div>
    </section>
</div>
