@props(['donations'])
@php
    $years = collect($donations)->map(fn($donation) => date('Y', strtotime($donation['date'])))->unique()->sortDesc();
    $months = collect($donations)->map(fn($donation) => date('n', strtotime($donation['date'])))->unique()->sort();
@endphp

<section class="donation-management__section">
    <h2>Every Donation Makes a Difference</h2>
    <p>Browse your complete donation history, review individual transactions and keep track of your contributions.</p>

    <div class="donation-management__filters">
        <div class="donation-management__field">
            <label for="year">Selected year</label>
            <select id="year" disabled class="form-control">
                <option value="">All</option>
                @foreach ($years as $year)
                    <option value="{{ $year }}">{{ $year }}</option>
                @endforeach
            </select>
        </div>
        <div class="donation-management__field">
            <label for="month">Selected month</label>
            <select id="month" disabled class="form-control">
                <option value="">All</option>
                @foreach ($months as $month)
                    <option value="{{ $month }}">{{ date('F', mktime(0, 0, 0, $month, 1)) }}</option>
                @endforeach
            </select>
        </div>
        <x-button variant="alt" size="sm" disabled>Reset filters</x-button>
        <x-button size="sm" disabled>Download selected</x-button>
    </div>

    <div class="donation-management__table">
        <table>
            <thead>
                <tr>
                    <th scope="col"><input type="checkbox" aria-label="Select all donations" disabled /></th>
                    <th scope="col">Date</th>
                    <th scope="col">Amount</th>
                    <th scope="col">Type</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse (collect($donations)->groupBy(fn($donation) => substr($donation['date'], 0, 4)) as $year => $yearDonations)
                    <tr class="donation-management__year">
                        <th colspan="5" scope="rowgroup">{{ $year }}</th>
                    </tr>
                    @foreach ($yearDonations as $donation)
                        <tr wire:key="donation-{{ $donation['id'] }}">
                            <td>
                                <input type="checkbox" aria-label="Select donation {{ $donation['id'] }}" disabled />
                            </td>
                            <td>{{ date('j F', strtotime($donation['date'])) }}</td>
                            <td>€{{ number_format($donation['amount'], 2) }}</td>
                            <td>
                                {{
                                    $donation['type'] === 'monthly'
                                        ? 'Monthly payment'
                                        : 'One-time donation'
                                }}
                            </td>
                            <td>
                                <x-button variant="blank" disabled aria-label="Donation actions"
                                    >&bull;&bull;&bull;</x-button
                                >
                            </td>
                        </tr>
                    @endforeach
                @empty
                    <tr>
                        <td colspan="5">No donations found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
