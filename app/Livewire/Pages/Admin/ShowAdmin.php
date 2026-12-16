<?php

namespace App\Livewire\Pages\Admin;

use App\Livewire\Concerns\ProtectsAuthenticatedState;
use App\Models\Donation;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.dashboard'), Title('Admin')]
class ShowAdmin extends Component
{
    use ProtectsAuthenticatedState;

    protected function requiredAbility(): ?string
    {
        return 'manage-support-roles';
    }

    public function render(): View
    {
        $totalDonations = (float) Donation::sum('amount');

        return view('pages.admin.show', [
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
