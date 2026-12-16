<aside
    x-data="{ collapsed: false }"
    :class="{ 'sidebar--collapsed': collapsed }"
    class="sidebar"
    aria-label="Dashboard sidebar"
>
    <div class="sidebar-panel">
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
                @include('components.layout.dashboard-navigation', ['idPrefix' => 'sidebar'])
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
    </div>
</aside>
