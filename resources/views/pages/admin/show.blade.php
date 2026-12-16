<main class="admin-page" aria-labelledby="admin-title">
    <header class="admin-page__header">
        <h1 id="admin-title">Total donations</h1>
        <p>All donations received, and how they are spread over the last 12 months.</p>
    </header>

    <section class="admin-stat" aria-labelledby="total-donations-title">
        <h2 id="total-donations-title" class="admin-stat__label">Total donations received</h2>
        <p class="admin-stat__value">€{{ number_format($totalDonations, 2) }}</p>
    </section>

    <section class="admin-charts" aria-label="Donation charts" wire:ignore x-data="adminCharts(@js($charts))">
        <section class="admin-charts__section" aria-labelledby="donation-sources-title">
            <h2 class="admin-charts__heading" id="donation-sources-title">Where the money comes from</h2>
            <figure class="admin-chart">
                <figcaption class="admin-chart__title">Personal vs business per month</figcaption>
                <div class="admin-chart__comparison">
                    <dl class="admin-chart__stats">
                        <div>
                            <dt>Personal</dt>
                            <dd>€{{ number_format(array_sum($charts['personal']), 2) }}</dd>
                        </div>
                        <div>
                            <dt>Business</dt>
                            <dd>€{{ number_format(array_sum($charts['business']), 2) }}</dd>
                        </div>
                    </dl>
                    <div class="admin-chart__canvas">
                        <canvas
                            x-ref="radar"
                            role="img"
                            aria-label="Radar chart comparing personal and business donations over the last 12 months"
                        ></canvas>
                    </div>
                </div>
            </figure>
        </section>

        <section class="admin-charts__section" aria-labelledby="donation-timeline-title">
            <h2 class="admin-charts__heading" id="donation-timeline-title">Donation timeline</h2>
            <figure class="admin-chart admin-chart--timeline">
                <figcaption class="admin-chart__title">Total donations per month</figcaption>
                <div class="admin-chart__canvas">
                    <canvas
                        x-ref="line"
                        role="img"
                        aria-label="Line chart of total donations per month over the last 12 months"
                    ></canvas>
                </div>
            </figure>

            <details class="admin-charts__table">
                <summary>Show the numbers as a table</summary>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th scope="col">Month</th>
                            <th scope="col">Personal</th>
                            <th scope="col">Business</th>
                            <th scope="col">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($charts['labels'] as $i => $month)
                            <tr>
                                <td>{{ $month }}</td>
                                <td>€{{ number_format($charts['personal'][$i], 2) }}</td>
                                <td>€{{ number_format($charts['business'][$i], 2) }}</td>
                                <td>€{{ number_format($charts['total'][$i], 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </details>
        </section>
    </section>

    <x-button :href="route('admin.users')" wire:navigate>Manage users</x-button>
</main>
