<nav
    class="border-primary-dark sticky top-0 z-50 mx-auto flex w-5/6 animate-[nav-scroll_linear_both] items-center justify-between rounded-xl bg-white px-4 py-2 shadow-md shadow-gray-500 [animation-range:0px_40px] [animation-timeline:scroll()] lg:w-4xl"
>
    <a href="{{ route('home') }}">
        <x-svg.full-logo class="h-8 w-full" />
    </a>
    <div class="flex items-center gap-2">
        <a class="px-2 py-1" href="{{ route('about') }}">About</a>
        <x-call-to-action_link class="text-white" href="{{ route('donations.create') }}"
            >Donate now</x-call-to-action_link
        >
        <a class="px-2 py-1" href="{{ route('login.show') }}">Login</a>
    </div>
</nav>
