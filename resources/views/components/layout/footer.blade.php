<div>
    <livewire:components.layout.fancy-section
        topBgColorClass="bg-white"
        bottomBgColorClass="bg-primary-dark"
        imageUrl="footerimg.png"
    />

    <footer class="bg-primary-dark w-full text-white">
        <div class="m-auto flex w-5/6 flex-col gap-2 sm:flex-row lg:w-4xl">
            <div class="flex flex-1 flex-col gap-2 md:flex-row">
                <div class="flex flex-1 flex-col">
                    <x-svg.full-logo class="h-fit w-full" />
                    <div>
                        <h3>Cleaner rivers. Healthier oceans.</h3>
                        <p>Together, we can protect our waterways and create a cleaner future for generations to come.</p>
                    </div>
                </div>
                <div class="flex flex-1 flex-col">
                    <h4>Category 1</h4>
                    <ul>
                        <li><a>A link!</a></li>
                    </ul>
                </div>
            </div>
            <div class="flex flex-1 flex-col gap-2 md:flex-row">
                <div class="flex flex-1 flex-col">
                    <h4>Category 1</h4>
                    <ul>
                        <li><a>A link!</a></li>
                    </ul>
                </div>
                <div class="flex flex-1 flex-col">
                    <h4>Category 1</h4>
                    <ul>
                        <li><a>A link!</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>
</div>
