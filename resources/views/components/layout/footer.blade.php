<div>
    <livewire:components.layout.fancy-section
        topBgColorClass="white"
        bottomBgColorClass="primary-dark"
        imageUrl="footerimg.png"
    />

    <footer class="bg-primary-dark w-full text-white">
        <div class="m-auto flex w-5/6 flex-col gap-2 sm:flex-row lg:w-4xl">
            <div class="flex flex-1 flex-col gap-2 md:flex-row">
                <div class="flex flex-1 flex-col">
                    <x-svg.full-logo class="h-fit w-full" />
                    <div class="flex flex-col gap-1">
                        <h3 class="text-xl font-bold">Cleaner rivers. Healthier oceans.</h3>
                        <p>Together, we can protect our waterways and create a cleaner future for generations to come.</p>
                    </div>
                </div>
                <div class="flex flex-1 flex-col">
                    <h3 class="text-xl font-bold">Projects and updates</h3>
                    <ul>
                        <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    </ul>
                </div>
            </div>
            <div class="flex flex-1 flex-col gap-2 md:flex-row">
                <div class="flex flex-1 flex-col">
                    <h3 class="text-xl font-bold">About us</h3>
                    <ul>
                        <li><a>A link!</a></li>
                    </ul>
                </div>
                <div class="flex flex-1 flex-col">
                    <h3 class="text-xl font-bold">Help</h3>
                    <ul>
                        <li><a>A link!</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>
</div>
