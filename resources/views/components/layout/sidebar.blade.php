@php
    $sections = [
        'General' => [['Overview', 'overview', 'dashboard'], ['Profile', 'person', 'dashboard.profile']],
        // 'Support' => [
        //     ['Search donation', 'hand-heart', 'support.donations'],
        //     ['Search supporter', 'person', 'support.supporters'],
        // ],
        // 'Admin' => [['Donations', 'hand-heart', 'admin.donations'], ['Users', 'person', 'admin.users']],
    ];
@endphp

<aside
    x-data="{ collapsed: false }"
    :class="{ 'sidebar--collapsed': collapsed }"
    class="sidebar"
    aria-label="Dashboard sidebar"
>
    <header class="sidebar-header">
        <h2 class="sidebar-label">Dashboard</h2>

        <button
            type="button"
            class="sidebar-toggle"
            @click="collapsed = !collapsed"
            :aria-label="collapsed ? 'Expand sidebar' : 'Collapse sidebar'"
            :aria-expanded="(!collapsed).toString()"
            aria-controls="sidebar-content"
        >
            <x-icon name="bar-close" aria-hidden="true" />
        </button>
    </header>

    <div id="sidebar-content" class="sidebar-content">
        <nav class="sidebar-nav" aria-label="Dashboard navigation">
            @foreach ($sections as $section => $items)
                <section aria-labelledby="sidebar-{{ Str::slug($section) }}">
                    <h3 id="sidebar-{{ Str::slug($section) }}" class="sidebar-label">{{ $section }}</h3>

                    <ul>
                        @foreach ($items as [$label, $icon, $route])
                            @php
                                $exists = Route::has($route);
                            @endphp

                            <li>
                                @if ($exists)
                                    <a
                                        href="{{ route($route) }}"
                                        wire:navigate
                                        title="{{ $label }}"
                                        @if (request()->routeIs($route))
                                            aria-current="page"
                                        @endif
                                    >
                                        <x-icon :name="$icon" aria-hidden="true" />
                                        <span class="sidebar-label">{{ $label }}</span>
                                    </a>
                                @else
                                    <span
                                        class="sidebar-link--disabled"
                                        aria-disabled="true"
                                        title="{{ $label }} — Coming soon"
                                    >
                                        <x-icon :name="$icon" aria-hidden="true" />
                                        <span class="sidebar-label">{{ $label }}</span>
                                    </span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endforeach
        </nav>

        <footer class="sidebar-footer">
            <form action="{{ url('/logout') }}" method="POST">
                @csrf

                <button class="main-button sidebar-footer__button" type="submit" title="Logout">
                    <x-icon name="logout" aria-hidden="true" />
                    <span class="sidebar-label">Logout</span>
                </button>
            </form>
        </footer>
    </div>
</aside>
