<div class="sidebar">
    <header class="sidebar-header">
        <h2>Dashboard</h2>

        <button
            type="button"
            class="sidebar-toggle"
            aria-label="Collapse sidebar"
            aria-expanded="true"
            aria-controls="sidebar-content"
        >
            <x-icon name="bar-close" />
        </button>
    </header>

    <div id="sidebar-content" class="sidebar-content">
        <button type="button" class="sidebar-search">
            <x-icon name="search" />
            <span>Search</span>
        </button>

        <nav class="sidebar-nav" aria-label="Dashboard navigation">
            <section aria-labelledby="general-heading">
                <h3 id="general-heading">General</h3>

                <ul>
                    <li>
                        <a href="{{ route('dashboard') }}" aria-current="page">
                            <x-icon name="overview" />
                            <span>Overview</span>
                        </a>
                    </li>
                    <li>
                        <a href="/dashboard/donations">
                            <x-icon name="hand-heart" />
                            <span>Donations</span>
                        </a>
                    </li>
                    <li>
                        <a href="/dashboard/profile">
                            <x-icon name="person" />
                            <span>Profile</span>
                        </a>
                    </li>
                </ul>
            </section>

            <section aria-labelledby="support-heading">
                <h3 id="support-heading">Support</h3>

                <ul>
                    <li>
                        <a href="/support/donations">
                            <x-icon name="hand-heart" />
                            <span>Search donation</span>
                        </a>
                    </li>
                    <li>
                        <a href="/support/supporters">
                            <x-icon name="person" />
                            <span>Search supporter</span>
                        </a>
                    </li>
                </ul>
            </section>

            <section aria-labelledby="admin-heading">
                <h3 id="admin-heading">Admin</h3>

                <ul>
                    <li>
                        <a href="/admin/donations">
                            <x-icon name="hand-heart" />
                            <span>Donations</span>
                        </a>
                    </li>
                    <li>
                        <a href="/admin/users">
                            <x-icon name="person" />
                            <span>Users</span>
                        </a>
                    </li>
                </ul>
            </section>
        </nav>

        <footer class="sidebar-footer">
            <form action="/logout" method="POST">
                @csrf

                <button type="submit">Logout</button>
            </form>
        </footer>
    </div>
</div>
