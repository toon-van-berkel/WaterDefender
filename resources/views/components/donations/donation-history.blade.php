@props(['donations'])
@php
    $years = collect($donations)->map(fn($donation) => date('Y', strtotime($donation['date'])))->unique()->sortDesc();

    $months = collect($donations)->map(fn($donation) => date('n', strtotime($donation['date'])))->unique()->sort();
@endphp

<section>
    <p class="text-sm font-bold text-[#01CBE1]">Your contribution history</p>

    <h2 class="text-3xl font-bold">Every Donation Makes a Difference</h2>

    <p class="mt-2 mb-6 text-sm text-black">Browse your complete donation history, review individual transactions and keep track of your contributions.</p>

    <!-- Filters -->
    <div class="mb-4 grid grid-cols-1 items-end gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="flex flex-col gap-1">
            <label for="year" class="text-sm font-bold"> Selected year </label>

            <select id="year" disabled class="rounded border border-[#003755] p-2">
                <option value="">All</option>

                @foreach ($years as $year)
                    <option value="{{ $year }}">{{ $year }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex flex-col gap-1">
            <label for="month" class="text-sm font-bold"> Selected month </label>

            <select id="month" disabled class="rounded border border-[#003755] p-2">
                <option value="">All</option>

                @foreach ($months as $month)
                    <option value="{{ $month }}">{{ date('F', mktime(0, 0, 0, $month, 1)) }}</option>
                @endforeach
            </select>
        </div>

        <button type="button" disabled class="rounded border border-[#003755] p-2 text-sm disabled:opacity-50">
            Reset filters
        </button>

        <button type="button" disabled class="rounded bg-[#003755] p-2 text-sm text-white disabled:opacity-50">
            Download selected
        </button>
    </div>

    <!-- Donation history table -->
    <div class="overflow-x-auto">
        <table class="w-full min-w-[500px] text-left text-sm">
            <thead class="bg-[#003755] text-white">
                <tr>
                    <th scope="col" class="p-3">
                        <input type="checkbox" aria-label="Select all donations" disabled />
                    </th>

                    <th scope="col" class="p-3">Date</th>
                    <th scope="col" class="p-3">Amount</th>
                    <th scope="col" class="p-3">Type</th>
                    <th scope="col" class="p-3">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse (collect($donations)->groupBy(fn($donation) => substr($donation['date'], 0, 4)) as $year => $yearDonations)
                    <tr class="bg-[#01CBE1]/30 font-bold">
                        <th colspan="5" scope="rowgroup" class="p-3">{{ $year }}</th>
                    </tr>

                    @foreach ($yearDonations as $donation)
                        <tr wire:key="donation-{{ $donation['id'] }}" class="border-b border-[#B3C3CB]">
                            <td class="p-3">
                                <input type="checkbox" aria-label="Select donation {{ $donation['id'] }}" disabled />
                            </td>

                            <td class="p-3">{{ date('j F', strtotime($donation['date'])) }}</td>

                            <td class="p-3">€{{ number_format($donation['amount'], 2) }}</td>

                            <td class="p-3">
                                {{
                                    $donation['type'] === 'monthly'
                                        ? 'Monthly payment'
                                        : 'One-time donation'
                                }}
                            </td>

                            <td class="p-3">
                                <button type="button" aria-label="Donation actions" disabled class="text-xl font-bold">
                                    &bull;&bull;&bull;
                                </button>
                            </td>
                        </tr>
                    @endforeach

                @empty
                    <tr>
                        <td colspan="5" class="p-6 text-center">No donations found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
