<section class="admin-page" aria-label="User directory">
    <header class="admin-page__header">
        <h1 id="user-directory-title">{{ $manage ? 'Manage users' : 'Search people' }}</h1>
        <p>Find accounts by name, email or role.</p>
    </header>

    @if (session('status'))
        <p role="status" class="admin-page__status">{{ session('status') }}</p>
    @endif

    <div class="user-directory__filters" role="search" aria-label="Search users">
        <label>
            Name or email
            <input
                class="form-control"
                type="search"
                wire:model.live.debounce.300ms="search"
                placeholder="Search people"
            />
        </label>
        <label>
            Role
            <select class="form-control" wire:model.live="roleFilter">
                <option value="">All roles</option>
                @foreach ($roles as $role)
                    <option value="{{ $role->value }}">{{ $role->name }}</option>
                @endforeach
            </select>
        </label>
    </div>

    <div class="admin-page__table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Role</th>
                    <th scope="col">Status</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    @php($status = $user->trashed() ? 'Deactivated' : ($user->is_guest ? 'Guest' : 'Active'))
                    <tr wire:key="directory-user-{{ $user->id }}">
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <span
                                class="badge badge--{{ strtolower($user->roles->name) }}"
                                >{{ $user->roles->name }}</span
                            >
                        </td>
                        <td>
                            <span class="badge badge--{{ strtolower($status) }}">{{ $status }}</span>
                        </td>
                        <td>
                            <x-action-menu :id="'user-actions-' . $user->id" :label="'Actions for ' . $user->name">
                                @if ($user->trashed())
                                    <a
                                        class="action-menu__item"
                                        href="{{ route($manage ? 'admin.supporters.donations' : 'supporter.activity', $user) }}"
                                        wire:navigate
                                        >View overview</a
                                    >
                                @else
                                    <a
                                        class="action-menu__item"
                                        href="{{ route('supporter.profile', $user) }}"
                                        wire:navigate
                                        >View overview</a
                                    >
                                @endif
                                @if ($manage && !$user->trashed() && $user->id !== auth()->id())
                                    <hr class="action-menu__divider" />
                                    @if ($user->roles !== \App\Enums\Role::Admin && !$user->is_guest)
                                        @if ($user->roles !== \App\Enums\Role::Support)
                                            <button
                                                type="button"
                                                class="action-menu__item"
                                                popovertarget="user-actions-{{ $user->id }}"
                                                popovertargetaction="hide"
                                                wire:click="changeRole({{ $user->id }}, 1)"
                                            >
                                                Grant support
                                            </button>
                                        @else
                                            <button
                                                type="button"
                                                class="action-menu__item"
                                                popovertarget="user-actions-{{ $user->id }}"
                                                popovertargetaction="hide"
                                                wire:click="changeRole({{ $user->id }}, 0)"
                                            >
                                                Revoke support
                                            </button>
                                        @endif
                                        <button
                                            type="button"
                                            class="action-menu__item"
                                            popovertarget="user-actions-{{ $user->id }}"
                                            popovertargetaction="hide"
                                            wire:click="changeRole({{ $user->id }}, 2)"
                                            wire:confirm="Grant administrator access?"
                                        >
                                            Grant admin
                                        </button>
                                    @endif
                                    <button
                                        type="button"
                                        class="action-menu__item action-menu__item--danger"
                                        popovertarget="user-actions-{{ $user->id }}"
                                        popovertargetaction="hide"
                                        wire:click="requestDisable({{ $user->id }})"
                                    >
                                        Disable account
                                    </button>
                                @endif
                            </x-action-menu>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="admin-table__empty">No users found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$users" label="users" navigation-label="User pages" scroll-to="#user-directory-title" />

    @if ($disablingUser)
        <x-popup id="disable-user" title="Disable account" close-action="cancelDisable">
            <p>Disable {{ $disablingUser->name }}? They will no longer be able to sign in. Their records will be retained.</p>
            <div class="popup__actions">
                <x-button variant="alt" wire:click="cancelDisable">Cancel</x-button>
                <x-button variant="danger" wire:click="confirmDisable">Disable account</x-button>
            </div>
        </x-popup>
    @endif
</section>
