<main class="admin-page" aria-labelledby="admin-title">
    <header class="admin-page__header">
        <h1 id="admin-title">Total donations</h1>
        <p>All donations received, and how they are spread over the last 12 months.</p>
    </header>

    <section class="admin-stat" aria-labelledby="total-donations-title">
        <h2 id="total-donations-title" class="admin-stat__label">Total donations received</h2>
        <p class="admin-stat__value">€{{ number_format($totalDonations, 2) }}</p>
    </section>

    <section
        class="admin-charts"
        aria-label="Donation charts"
        wire:ignore
        x-data="adminCharts(@js($charts))"
    >
        <figure class="admin-chart">
            <figcaption class="admin-chart__title">Donations per month</figcaption>
            <div class="admin-chart__canvas">
                <canvas x-ref="line" role="img" aria-label="Line chart of total donations per month over the last 12 months"></canvas>
            </div>
        </figure>

        <figure class="admin-chart">
            <figcaption class="admin-chart__title">Personal vs business per month</figcaption>
            <div class="admin-chart__canvas">
                <canvas x-ref="radar" role="img" aria-label="Radar chart comparing personal and business donations per month"></canvas>
            </div>
        </figure>

        <details class="admin-charts__table">
            <summary>Show the numbers as a table</summary>
            <table class="admin-table">
                <thead>
                <tr>
                    <th scope="col">Month</th>
                    <th scope="col">Personal</th>
                    <th scope="col">Business</th>
                    <th scope="col">Total</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($charts['labels'] as $i => $month)
                    <tr>
                        <td>{{ $month }}</td>
                        <td>€{{ number_format($charts['personal'][$i], 2) }}</td>
                        <td>€{{ number_format($charts['business'][$i], 2) }}</td>
                        <td>€{{ number_format($charts['total'][$i], 2) }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </details>
    </section>

    <header class="admin-page__header admin-page__header--section">
        <h2 id="support-roles-title">Support roles</h2>
        <p>Grant or revoke access to support features.</p>
    </header>

    @if (session('status'))
        <p role="status" class="admin-page__status">{{ session('status') }}</p>
    @endif

    <div class="admin-page__table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Role</th>
                    <th scope="col"><span class="sr-only">Actions</span></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr wire:key="user-{{ $user->id }}">
                        <td class="admin-table__name">
                            @if (filled($user->name))
                                {{ $user->name }}
                            @else
                                <span class="admin-table__muted">No name</span>
                            @endif
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <span @class([
                                'role-badge',
                                'role-badge--support' => $user->roles === \App\Enums\Role::Support,
                            ])>
                                {{ $user->roles->name }}
                            </span>
                        </td>
                        <td>
                            <div class="admin-table__actions">
                                @if ($user->roles === \App\Enums\Role::Support)
                                    <x-button
                                        variant="alt"
                                        size="sm"
                                        wire:click="revokeSupport({{ $user->id }})"
                                        wire:confirm="Revoke support access for {{ $user->name }}?"
                                    >
                                        Revoke support
                                    </x-button>
                                @else
                                    <x-button
                                        variant="main"
                                        size="sm"
                                        wire:click="grantSupport({{ $user->id }})"
                                    >
                                        Grant support
                                    </x-button>
                                @endif

                                <x-button
                                    variant="ex"
                                    size="sm"
                                    :href="route('admin.supporters.donations', $user)"
                                    wire:navigate
                                >
                                    View donations
                                </x-button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="admin-table__empty">No users yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</main>
