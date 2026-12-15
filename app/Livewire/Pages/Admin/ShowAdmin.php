<?php

namespace App\Livewire\Pages\Admin;

use App\Enums\Role;
use App\Models\Donation;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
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
            'charts' => $this->donationCharts(),
        ]);
    }

    /**
     * Donation totals per month for the last 12 months, for the admin charts.
     *
     * @return array{labels: array<int, string>, total: array<int, float>, personal: array<int, float>, business: array<int, float>}
     */
    private function donationCharts(): array
    {
        $start = now()->startOfMonth()->subMonths(11);

        $months = collect(range(0, 11))
            ->map(fn (int $i): CarbonImmutable => $start->addMonths($i));

        $donations = Donation::query()
            ->where('created_at', '>=', $start)
            ->get(['amount', 'donor_type', 'created_at']);

        return [
            'labels' => $months->map(fn (CarbonImmutable $month): string => $month->format('M Y'))->all(),
            'total' => $this->sumPerMonth($donations, $months),
            'personal' => $this->sumPerMonth($donations->where('donor_type', '!=', 'business'), $months),
            'business' => $this->sumPerMonth($donations->where('donor_type', 'business'), $months),
        ];
    }

    /**
     * @param  Collection<int, Donation>  $donations
     * @param  Collection<int, CarbonImmutable>  $months
     * @return array<int, float>
     */
    private function sumPerMonth(Collection $donations, Collection $months): array
    {
        return $months
            ->map(fn (CarbonImmutable $month): float => round((float) $donations
                ->filter(fn (Donation $donation): bool => (bool) $donation->created_at?->isSameMonth($month))
                ->sum('amount'), 2))
            ->all();
    }
}
