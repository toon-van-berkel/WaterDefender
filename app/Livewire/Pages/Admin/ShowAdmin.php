<?php

namespace App\Livewire\Pages\Admin;

use App\Enums\Role;
use App\Models\Donation;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.dashboard'), Title('Admin')]
class ShowAdmin extends Component
{
    public function grantSupport(int $userId): void
    {
        $this->changeRole($userId, Role::Support);
    }

    private function changeRole(int $userId, Role $role): void
    {
        Gate::authorize('manage-support-roles');

        $user = User::findOrFail($userId);

        abort_if($user->roles === Role::Admin, 403);

        $user->roles = $role;
        $user->save();

        session()->flash('status', $role === Role::Support
            ? "{$user->name} now has support access."
            : "Support access revoked for {$user->name}.");
    }

    public function revokeSupport(int $userId): void
    {
        $this->changeRole($userId, Role::User);
    }

    public function render(): View
    {
        $users = User::query()
            ->where('roles', '!=', Role::Admin)
            ->orderBy('name')
            ->get();

        $totalDonations = (float) Donation::sum('amount');

        return view('pages.admin.show', [
            'users' => $users,
            'totalDonations' => $totalDonations,
        ]);
    }
}
