<?php

namespace App\Livewire;

use App\Enums\Role;
use App\Livewire\Concerns\ProtectsAuthenticatedState;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.dashboard'), Title('Users')]
class UserDirectory extends Component
{
    use ProtectsAuthenticatedState;

    protected function requiredAbility(): ?string
    {
        return 'access-support';
    }

    use WithPagination;

    public string $search = '';

    public string $roleFilter = '';

    #[Locked]
    public bool $manage = false;

    #[Locked]
    public ?int $disablingUserId = null;

    public function mount(bool $manage = false): void
    {
        Gate::authorize('access-support');
        $this->manage = $manage || request()->routeIs('admin.users');

        if ($this->manage) {
            Gate::authorize('manage-support-roles');
        }
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedRoleFilter(): void
    {
        $this->resetPage();
    }

    public function changeRole(int $userId, int $role): void
    {
        Gate::authorize('manage-support-roles');
        $newRole = Role::tryFrom($role);
        abort_if($newRole === null, 422);

        DB::transaction(function () use ($userId, $newRole): void {
            $user = User::query()->lockForUpdate()->findOrFail($userId);
            abort_if($user->roles === Role::Admin || $user->is_guest || $user->id === auth()->id(), 403);
            if ($user->roles === $newRole) {
                return;
            }
            $user->roles = $newRole;
            $user->save();
            app(ActivityLogger::class)->log('user.role_updated', (int) auth()->id(), $user);
            session()->flash('status', "{$user->name} now has the {$newRole->name} role.");
        });
    }

    public function requestDisable(int $userId): void
    {
        Gate::authorize('manage-support-roles');
        $user = User::findOrFail($userId);
        abort_if($user->id === auth()->id(), 403);
        $this->disablingUserId = $user->id;
    }

    public function cancelDisable(): void
    {
        $this->disablingUserId = null;
    }

    public function confirmDisable(): void
    {
        Gate::authorize('manage-support-roles');
        abort_if($this->disablingUserId === null, 404);

        DB::transaction(function (): void {
            $user = User::query()->lockForUpdate()->findOrFail($this->disablingUserId);
            abort_if($user->id === auth()->id(), 403);
            $user->remember_token = null;
            $user->save();
            $user->delete();
            app(ActivityLogger::class)->log('user.disabled', (int) auth()->id(), $user);
            session()->flash('status', "{$user->name}'s account has been disabled.");
        });

        $this->disablingUserId = null;
    }

    public function render(): View
    {
        Gate::authorize('access-support');
        if ($this->manage) {
            Gate::authorize('manage-support-roles');
        }
        $search = trim($this->search);
        $role = ctype_digit($this->roleFilter) ? Role::tryFrom((int) $this->roleFilter) : null;
        $users = User::withTrashed()
            ->when(! $this->manage, fn (Builder $query) => $query->whereNotIn('roles', [Role::Support->value, Role::Admin->value]))
            ->when($search !== '', fn (Builder $query) => $query->where(fn (Builder $query) => $query
                ->where('name', 'like', '%'.$search.'%')->orWhere('email', 'like', '%'.$search.'%')))
            ->when($role !== null, fn (Builder $query) => $query->where('roles', $role->value))
            ->orderBy('name')->orderBy('id')->paginate(20);

        return view('livewire.user-directory', [
            'users' => $users,
            'roles' => array_values(array_filter(
                Role::cases(),
                fn (Role $role): bool => $this->manage || ! in_array($role, [Role::Support, Role::Admin], true),
            )),
            'disablingUser' => $this->disablingUserId === null ? null : User::find($this->disablingUserId),
        ]);
    }
}
