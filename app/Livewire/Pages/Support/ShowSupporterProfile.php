<?php

namespace App\Livewire\Pages\Support;

use App\Livewire\Concerns\ProtectsAuthenticatedState;
use App\Models\ActivityLog;
use App\Models\User;
use App\Support\ActivityPresenter;
use App\Support\DonationCountries;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.dashboard'), Title('Supporter overview')]
class ShowSupporterProfile extends Component
{
    use ProtectsAuthenticatedState;

    protected function requiredAbility(): ?string
    {
        return 'access-support';
    }

    use WithPagination;

    public User $supporter;

    public function mount(User $supporter): void
    {
        $this->supporter = $supporter;
        $this->authorizeSupporterAccess();
    }

    public function render(): View
    {
        $this->authorizeSupporterAccess();

        $donations = $this->supporter->donations()
            ->withTrashed()
            ->with('adjustments')
            ->latest('created_at')
            ->latest('id')
            ->paginate(20, pageName: 'donationsPage');
        $activities = ActivityLog::query()
            ->with(['user', 'subject'])
            ->where(fn (Builder $query) => $query->where('user_id', $this->supporter->id)
                ->orWhere(fn (Builder $query) => $query->where('subject_type', $this->supporter->getMorphClass())
                    ->where('subject_id', $this->supporter->id)))
            ->latest('created_at')
            ->latest('id')
            ->paginate(25, pageName: 'activityPage');
        $countryCode = $this->supporter->country ?: $this->supporter->donations()
            ->withTrashed()
            ->latest('created_at')
            ->value('donor_country');

        return view('pages.support.profile', [
            'supporter' => $this->supporter,
            'donations' => $donations,
            'activities' => $activities,
            'presenter' => app(ActivityPresenter::class),
            'country' => $countryCode === null
                ? null
                : DonationCountries::options()[strtoupper($countryCode)] ?? $countryCode,
        ]);
    }

    private function authorizeSupporterAccess(): void
    {
        $this->authorize('viewDonationHistory', $this->supporter);
    }
}
