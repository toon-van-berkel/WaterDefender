<?php

namespace App\Livewire\Pages\Admin;

use App\Livewire\Concerns\ProtectsAuthenticatedState;
use App\Models\ActivityLog;
use App\Models\Donation;
use App\Models\User;
use App\Support\ActivityPresenter;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.dashboard'), Title('Activity')]
class ActivityIndex extends Component
{
    use ProtectsAuthenticatedState;

    protected function requiredAbility(): ?string
    {
        return 'manage-support-roles';
    }

    use WithPagination;

    public string $search = '';

    public string $typeFilter = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedTypeFilter(): void
    {
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->search = '';
        $this->typeFilter = '';
        $this->resetPage();
    }

    public function render(): View
    {
        $presenter = app(ActivityPresenter::class);
        $search = trim($this->search);
        $activityTypes = $presenter->types();
        $activityEvents = $presenter->events();
        $typeEvent = $activityEvents[$this->typeFilter] ?? null;

        $activities = ActivityLog::query()
            ->with(['user', 'subject'])
            ->when($search !== '', function (Builder $query) use ($activityTypes, $activityEvents, $search): void {
                $term = '%'.$search.'%';
                $matchingEvents = collect($activityTypes)
                    ->filter(fn (string $title): bool => Str::contains($title, $search, ignoreCase: true))
                    ->keys()
                    ->map(fn (string $filter) => $activityEvents[$filter]);

                $query->where(function (Builder $query) use ($term, $matchingEvents): void {
                    $query->whereHas('user', fn (Builder $userQuery) => $userQuery
                        ->where('name', 'like', $term)
                        ->orWhere('email', 'like', $term))
                        ->orWhereHasMorph('subject', [User::class], fn (Builder $userQuery) => $userQuery
                            ->where('name', 'like', $term)
                            ->orWhere('email', 'like', $term))
                        ->orWhereHasMorph('subject', [Donation::class], fn (Builder $donationQuery) => $donationQuery
                            ->where('donor_first_name', 'like', $term)
                            ->orWhere('donor_last_name', 'like', $term)
                            ->orWhere('donor_email', 'like', $term)
                            ->orWhere('amount', 'like', $term)
                            ->orWhere('payment_method', 'like', $term))
                        ->when($matchingEvents->isNotEmpty(), fn (Builder $query) => $query->orWhereIn('event', $matchingEvents));
                });
            })
            ->when($typeEvent, fn (Builder $query) => $query->where('event', $typeEvent))
            ->latest('created_at')
            ->latest('id')
            ->paginate(25);

        $activityGroups = $activities->getCollection()
            ->map(fn (ActivityLog $activity): array => [
                'activity' => $activity,
                'presentation' => $presenter->present($activity),
            ])
            ->groupBy(fn (array $item): string => $item['activity']->created_at
                ? Carbon::parse($item['activity']->created_at)->toDateString()
                : 'unknown');

        return view('pages.admin.activity-index', [
            'activities' => $activities,
            'activityGroups' => $activityGroups,
            'activityTypes' => $activityTypes,
        ]);
    }
}
