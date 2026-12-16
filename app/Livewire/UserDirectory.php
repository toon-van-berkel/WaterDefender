<?php

namespace App\Livewire;

use App\Actions\Fortify\PasswordValidationRules;
use App\Enums\Role;
use App\Livewire\Concerns\ProtectsAuthenticatedState;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Support\PersonalNames;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.dashboard')]
class UserDirectory extends Component
{
    use PasswordValidationRules, ProtectsAuthenticatedState;

    protected function requiredAbility(): ?string
    {
        return 'access-support';
    }

    use WithPagination;

    public string $search = '';

    public string $roleFilter = '';

    #[Locked]
    public bool $editingAccount = false;

    #[Locked]
    public ?int $editingUserId = null;

    public string $accountFirstName = '';

    public string $accountLastName = '';

    public string $accountEmail = '';

    public string $accountPassword = '';

    public string $accountPasswordConfirmation = '';

    #[Locked]
    public bool $manage = false;

    #[Locked]
    public ?int $disablingUserId = null;

    #[Locked]
    public ?int $activatingUserId = null;

    #[Locked]
    public ?int $adminPermissionUserId = null;

    #[Locked]
    public bool $grantingAdminPermissions = false;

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

    public function editAccount(?int $id = null): void
    {
        Gate::authorize('manage-support-roles');
        $user = $id === null ? null : User::findOrFail($id);
        if ($user !== null) {
            $this->authorize('manageNames', $user);
        }

        $this->resetValidation();
        $this->editingUserId = $id;
        $this->accountFirstName = (string) $user?->first_name;
        $this->accountLastName = (string) $user?->last_name;
        $this->accountEmail = (string) $user?->email;
        $this->accountPassword = '';
        $this->accountPasswordConfirmation = '';
        $this->editingAccount = true;
    }

    public function closeAccount(): void
    {
        $this->editingAccount = false;
        $this->editingUserId = null;
        $this->accountPassword = '';
        $this->accountPasswordConfirmation = '';
        $this->resetValidation();
    }

    public function saveAccount(): void
    {
        Gate::authorize('manage-support-roles');
        $user = $this->editingUserId === null ? null : User::findOrFail($this->editingUserId);
        if ($user !== null) {
            $this->authorize('manageNames', $user);
        }

        $rules = [
            'accountFirstName' => PersonalNames::rules(),
            'accountLastName' => PersonalNames::rules(),
        ];
        if ($user === null) {
            $this->accountEmail = Str::lower(trim($this->accountEmail));
            $rules['accountEmail'] = ['required', 'email', 'max:255'];
            $rules['accountPassword'] = $this->passwordRules(false);
            $rules['accountPasswordConfirmation'] = ['required', 'same:accountPassword'];
        }
        $this->validate($rules);

        if ($user === null && User::withTrashed()->whereRaw('LOWER(email) = ?', [$this->accountEmail])->exists()) {
            $this->addError('accountEmail', 'The account email has already been taken.');

            return;
        }

        $attributes = [
            'first_name' => trim($this->accountFirstName),
            'last_name' => trim($this->accountLastName),
            'name' => PersonalNames::fullName($this->accountFirstName, $this->accountLastName),
        ];

        if ($user === null) {
            User::create([...$attributes, 'email' => $this->accountEmail,
                'password' => Hash::make($this->accountPassword), 'roles' => Role::User]);
        } else {
            $user->forceFill($attributes)->save();
        }

        $this->closeAccount();
        session()->flash('status', 'Account saved.');
    }

    public function changeRole(int $userId, int $role): void
    {
        Gate::authorize('manage-support-roles');
        $newRole = Role::tryFrom($role);
        abort_if($newRole === null, 422);

        $this->applyRoleChange($userId, $newRole, allowAdminChange: false);
    }

    public function requestAdminPermissions(int $userId, bool $grant): void
    {
        Gate::authorize('manage-support-roles');
        $user = User::findOrFail($userId);
        $this->authorize($grant ? 'changeRole' : 'revokeAdmin', $user);

        $this->adminPermissionUserId = $user->id;
        $this->grantingAdminPermissions = $grant;
    }

    public function cancelAdminPermissions(): void
    {
        $this->adminPermissionUserId = null;
        $this->grantingAdminPermissions = false;
    }

    public function confirmAdminPermissions(): void
    {
        Gate::authorize('manage-support-roles');
        abort_if($this->adminPermissionUserId === null, 404);

        $this->applyRoleChange(
            $this->adminPermissionUserId,
            $this->grantingAdminPermissions ? Role::Admin : Role::User,
            allowAdminChange: true,
        );
        $this->cancelAdminPermissions();
    }

    private function applyRoleChange(int $userId, Role $newRole, bool $allowAdminChange): void
    {
        DB::transaction(function () use ($userId, $newRole, $allowAdminChange): void {
            $user = User::query()->lockForUpdate()->findOrFail($userId);
            abort_if(! $allowAdminChange && ($newRole === Role::Admin || $user->roles === Role::Admin), 403);
            if ($allowAdminChange && ($newRole === Role::Admin) === ($user->roles === Role::Admin)) {
                return;
            }
            $this->authorize(
                $user->roles === Role::Admin && $newRole === Role::User ? 'revokeAdmin' : 'changeRole',
                $user
            );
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
        $this->authorize('disable', $user);
        $this->disablingUserId = $user->id;
    }

    public function cancelDisable(): void
    {
        $this->disablingUserId = null;
    }

    public function requestActivate(int $userId): void
    {
        Gate::authorize('manage-support-roles');
        $user = User::onlyTrashed()->findOrFail($userId);
        $this->authorize('disable', $user);
        $this->activatingUserId = $user->id;
    }

    public function cancelActivate(): void
    {
        $this->activatingUserId = null;
    }

    public function confirmActivate(): void
    {
        Gate::authorize('manage-support-roles');
        abort_if($this->activatingUserId === null, 404);

        DB::transaction(function (): void {
            $user = User::onlyTrashed()->lockForUpdate()->findOrFail($this->activatingUserId);
            $this->authorize('disable', $user);
            $user->restore();
            app(ActivityLogger::class)->log('user.activated', (int) auth()->id(), $user);
            session()->flash('status', "{$user->name}'s account has been activated.");
        });

        $this->activatingUserId = null;
    }

    public function confirmDisable(): void
    {
        Gate::authorize('manage-support-roles');
        abort_if($this->disablingUserId === null, 404);

        DB::transaction(function (): void {
            $user = User::query()->lockForUpdate()->findOrFail($this->disablingUserId);
            $this->authorize('disable', $user);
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

        return view('pages.user.directory', [
            'users' => $users,
            'roles' => array_values(array_filter(
                Role::cases(),
                fn (Role $role): bool => $this->manage || ! in_array($role, [Role::Support, Role::Admin], true),
            )),
            'disablingUser' => $this->disablingUserId === null ? null : User::find($this->disablingUserId),
            'activatingUser' => $this->activatingUserId === null ? null : User::onlyTrashed()->find($this->activatingUserId),
        ])->title($this->manage ? 'Manage users' : 'Search Supporters');
    }
}
