<main class="admin-page" aria-labelledby="admin-title">
    <header class="admin-page__header">
        <h1 id="admin-title">Support roles</h1>
        <p>Grant or revoke access to support features.</p>
    </header>

    <section class="admin-stat" aria-labelledby="total-donations-title">
        <h2 id="total-donations-title" class="admin-stat__label">Total donations received</h2>
        <p class="admin-stat__value">€{{ number_format($totalDonations, 2) }}</p>
    </section>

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
