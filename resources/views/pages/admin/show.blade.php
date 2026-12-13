<main class="admin-page" aria-labelledby="admin-title">
    <header>
        <h1 id="admin-title">Support roles</h1>
        <p>Grant or revoke access to support features.</p>
    </header>

    @if (session('status'))
        <p role="status">{{ session('status') }}</p>
    @endif

    <table>
        <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th><span class="sr-only">Actions</span></th>
        </tr>
        </thead>
        <tbody>
        @forelse ($users as $user)
            <tr wire:key="user-{{ $user->id }}">
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->roles->name }}</td>
                <td>
                    @if ($user->roles === \App\Enums\Role::Support)
                        <button type="button"
                                wire:click="revokeSupport({{ $user->id }})"
                                wire:confirm="Revoke support access for {{ $user->name }}?">
                            Revoke support
                        </button>
                    @else
                        <button type="button"
                                wire:click="grantSupport({{ $user->id }})">
                            Grant support
                        </button>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="3">No users yet.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</main>
