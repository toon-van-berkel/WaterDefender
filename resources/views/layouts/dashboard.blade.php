<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <title>{{ $title ?? '' }} | {{ config('app.name', 'Laravel') }}</title>

    <!-- Icons -->
    <link rel="icon" href="/favicon.ico" sizes="any" />
    <link rel="icon" href="/favicon.svg" type="image/svg+xml" />
    <link rel="apple-touch-icon" href="/apple-touch-icon.png" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net" />
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Assets -->
    @vite(['resources/css/app.css', 'resources/css/app.scss', 'resources/js/app.js'])

    @livewireStyles
</head>

<body class="font-sans antialiased">
    <div
        class="site-shell"
        x-data="{
            mobileNavigationOpen: false,
            mobileNavigationScrollY: 0,
            openMobileNavigation() {
                this.mobileNavigationScrollY = window.scrollY;
                this.mobileNavigationOpen = true;
                document.body.style.overflow = 'hidden';
                $nextTick(() => document.querySelector('.navbar__menu-button')?.focus());
            },
            closeMobileNavigation() {
                if (!this.mobileNavigationOpen) return;
                this.mobileNavigationOpen = false;
                document.body.style.overflow = '';
                window.scrollTo(0, this.mobileNavigationScrollY);
                $nextTick(() => document.querySelector('.navbar__menu-button')?.focus());
            },
            containNavigationFocus(event) {
                if (!this.mobileNavigationOpen) return;
                const trigger = document.querySelector('.navbar__menu-button');
                const links = [...document.querySelectorAll('#mobile-navigation a, #mobile-navigation button')].filter(
                    (el) => el.getClientRects().length,
                );
                const last = links.at(-1);
                if (event.shiftKey && document.activeElement === trigger) {
                    event.preventDefault();
                    last?.focus();
                } else if (!event.shiftKey && document.activeElement === last) {
                    event.preventDefault();
                    trigger?.focus();
                }
            },
        }"
        x-on:keydown.tab="containNavigationFocus($event)"
        x-on:keydown.escape.window="closeMobileNavigation()"
        x-on:livewire:navigated.window="closeMobileNavigation()"
    >
        <a class="skip-link" href="#main-content" :inert="mobileNavigationOpen">Skip to main content</a>
        <header class="site-header {{ request()->routeIs('home') ? 'site-header--overlay' : '' }}">
            <livewire:components.layout.navbar />
        </header>

        <div class="site-workspace" :inert="mobileNavigationOpen">
            <livewire:components.layout.sidebar />

            <div class="site-content" :inert="mobileNavigationOpen">
                @unless (request()->routeIs('dashboard.donations.retry', 'dashboard.profile.edit'))
                    <div class="site-breadcrumbs">
                        <livewire:components.layout.breadcrumbs />
                    </div>
                @endunless
                <main class="site-main" id="main-content" tabindex="-1">{{ $slot }}</main>
            </div>
            <livewire:components.layout.supportChat />
        </div>
        <div :inert="mobileNavigationOpen">
            <livewire:components.layout.footer />
        </div>
    </div>

    @livewireScripts
</body>
</html>
