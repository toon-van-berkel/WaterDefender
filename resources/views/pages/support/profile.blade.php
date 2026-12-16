<div class="admin-page supporter-overview" aria-labelledby="supporter-overview-title">
    <header class="admin-page__header">
        <h1 id="supporter-overview-title">Supporter overview</h1>
        <p>Account details, activity and donation history.</p>
    </header>

    @if ($supporter->trashed())
        <p role="status" class="supporter-overview__deactivated">Account deleted on {{ $supporter->deleted_at->format('j F Y') }}.</p>
    @endif

    <x-supporter.details :supporter="$supporter" :country="$country" />

    <section class="supporter-overview__section" aria-labelledby="supporter-activity-title">
        <header class="admin-page__header admin-page__header--section">
            <h2 id="supporter-activity-title">Activity for {{ $supporter->name }}</h2>
            @if ($supporter->trashed())
                <p>Account disabled.</p>
            @endif
        </header>

        @if ($activities->total() > 0)
            <div class="admin-page__table-wrapper" role="region" aria-label="Supporter activity" tabindex="0">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th scope="col">Date</th>
                            <th scope="col">Activity</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($activities as $activity)
                            @php($presentation = $presenter->present($activity))
                            <tr wire:key="supporter-activity-{{ $activity->id }}">
                                <td>
                                    {{
                                        $activity->created_at?->format('Y-m-d H:i') ??
                                            'Unknown'
                                    }}
                                </td>
                                <td>{{ $presentation['title'] }} — {{ $presentation['description'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <x-pagination
                :paginator="$activities"
                label="activities"
                navigation-label="Supporter activity pages"
                scroll-to="#supporter-activity-title"
            />
        @else
            <p>No activity for this user.</p>
        @endif
    </section>

    <section class="supporter-overview__section" aria-labelledby="supporter-donation-history-title">
        <header class="admin-page__header admin-page__header--section">
            <h2 id="supporter-donation-history-title">Donation history</h2>
            @if ($donations->total() > 0)
                <p>{{ $donations->total() }} recorded {{ str('payment')->plural($donations->total()) }}.</p>
            @endif
        </header>

        @if ($donations->total() > 0)
            <div class="admin-page__table-wrapper" role="region" aria-label="Donation history" tabindex="0">
                <table class="admin-table supporter-overview__table">
                    <thead>
                        <tr>
                            <th scope="col">Date</th>
                            <th scope="col">Amount</th>
                            <th scope="col">Type</th>
                            <th scope="col">Payment status</th>
                            <th scope="col">Payment method</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($donations as $donation)
                            @php($paymentStatus = $donation->paymentStatusLabel())
                            <tr wire:key="supporter-donation-{{ $donation->id }}">
                                <td>
                                    <time
                                        datetime="{{ $donation->created_at->toIso8601String() }}"
                                        >{{ $donation->created_at->format('j F Y, H:i') }}</time
                                    >
                                </td>
                                <td>€{{ number_format((float) $donation->amount, 2) }}</td>
                                <td>{{ $donation->donationTypeLabel() }}</td>
                                <td>
                                    <span class="badge {{ $paymentStatus === 'Paid' ? 'badge--active' : '' }}">
                                        {{ $paymentStatus }}
                                    </span>
                                </td>
                                <td>{{ $donation->paymentMethodLabel() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <x-pagination
                :paginator="$donations"
                label="payments"
                navigation-label="Supporter donation pages"
                scroll-to="#supporter-donation-history-title"
            />
        @else
            <p>This user never donated before.</p>
        @endif
    </section>
</div>
