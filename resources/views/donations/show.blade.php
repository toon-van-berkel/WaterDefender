<div class="min-h-screen bg-white px-6 pb-12 pt-24
            text-[#003755] sm:px-12 lg:px-[12%]">

    <section class="w-full max-w-4xl">
        <p class="font-bold text-[#01CBE1]">
            Donation overview
        </p>

        <h1 class="mb-8 text-4xl font-bold sm:text-5xl">
            All Your Donations <br>
            in One Place
        </h1>
        

        <!-- Active donations -->

        <p class="text-sm font-bold text-[#01CBE1]">
            Donation overview
        </p>

        <h2 class="text-3xl font-bold">
            Your Active Donations
        </h2>

        <p class="mb-6 mt-2 text-sm text-black">
            View and manage your active donations.
            Keep track of your recurring contributions
            and manage your monthly donation amount.
        </p>


        <!-- Monthly donation card -->

        <div class="mb-8 rounded-xl border border-[#003755]
                    bg-white p-6 shadow-sm">
            <div class="flex flex-wrap items-center gap-6">
                <div class="flex h-16 w-16 items-center
                            justify-center rounded-xl
                            bg-[#B3C3CB]">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-9 w-9"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="2">

                        <rect x="3" y="5" width="18"
                              height="16" rx="2"/>

                        <path d="M16 3v4M8 3v4M3 10h18"/>
                    </svg>
                </div>

                <div>
                    <p class="text-sm font-bold">
                        Active monthly donation
                    </p>

                    <div class="flex flex-wrap items-center gap-4">
                        <div>
                            <span class="text-4xl font-bold">
                                €{{ number_format($monthlyAmount, 2) }}
                            </span>

                            <span class="text-sm">
                                /month
                            </span>
                        </div>

                        @if ($monthlyAmount > 0)
                            <span class="rounded-full bg-[#01CBE1]
                                         px-3 py-1 text-xs font-bold">
                                Active
                            </span>

                        @else
                            <span class="rounded-full bg-[#B3C3CB]
                                         px-3 py-1 text-xs font-bold">
                                Inactive
                            </span>
                        @endif
                    </div>

                    <div class="mt-4 flex flex-wrap gap-3">
                        <button
                            type="button"
                            disabled
                            class="rounded bg-[#003755]
                                   px-6 py-2 text-sm text-white
                                   disabled:opacity-50">
                            Change amount
                        </button>

                        <button
                            type="button"
                            disabled
                            class="rounded border border-[#003755]
                                   px-6 py-2 text-sm
                                   disabled:opacity-50">
                            Pause
                        </button>

                        <button
                            type="button"
                            disabled
                            class="rounded border border-[#003755]
                                   px-6 py-2 text-sm
                                   disabled:opacity-50">
                            Cancel
                        </button>
                    </div>
                </div>
            </div>
        </div>


        <!-- Donation history -->

        <p class="text-sm font-bold text-[#01CBE1]">
            Your contribution history
        </p>

        <h2 class="text-3xl font-bold">
            Every Donation Makes a Difference
        </h2>

        <p class="mb-6 mt-2 text-sm text-black">
            Browse your complete donation history,
            review individual transactions and keep
            track of your contributions.
        </p>


        <!-- Filters -->

        <div class="mb-4 grid grid-cols-1 items-end
                    gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="flex flex-col gap-1">
                <label for="year" class="text-sm font-bold">
                    Selected year
                </label>

                <select
                    id="year"
                    disabled
                    class="rounded border border-[#003755] p-2">

                    <option>All</option>
                    <option>2026</option>
                </select>
            </div>

            <div class="flex flex-col gap-1">
                <label for="month" class="text-sm font-bold">
                    Selected month
                </label>

                <select
                    id="month"
                    disabled
                    class="rounded border border-[#003755] p-2">

                    <option>All</option>
                    <option>November</option>
                    <option>December</option>
                </select>
            </div>

            <button
                type="button"
                disabled
                class="rounded border border-[#003755]
                       p-2 text-sm disabled:opacity-50">
                Reset filters
            </button>

            <button
                type="button"
                disabled
                class="rounded bg-[#003755] p-2
                       text-sm text-white disabled:opacity-50">
                Download selected
            </button>
        </div>


        <!-- Donation history table -->

        <div class="overflow-x-auto">
            <table class="w-full min-w-[500px] text-left text-sm">
                <thead class="bg-[#003755] text-white">
                    <tr>
                        <th scope="col" class="p-3">
                            <input type="checkbox"
                                   aria-label="Select all donations"
                                   disabled>
                        </th>

                        <th scope="col" class="p-3">Date</th>
                        <th scope="col" class="p-3">Amount</th>
                        <th scope="col" class="p-3">Type</th>
                        <th scope="col" class="p-3">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse (
                        collect($donations)->groupBy(
                            fn ($donation) => substr($donation['date'], 0, 4)
                        ) as $year => $yearDonations
                    )
                        <tr class="bg-[#01CBE1]/30 font-bold">
                            <th colspan="5" scope="rowgroup" class="p-3">
                                {{ $year }}
                            </th>
                        </tr>

                        @foreach ($yearDonations as $donation)
                            <tr
                                wire:key="donation-{{ $donation['id'] }}"
                                class="border-b border-[#B3C3CB]">

                                <td class="p-3">
                                    <input
                                        type="checkbox"
                                        aria-label="Select donation {{ $donation['id'] }}"
                                        disabled
                                    >
                                </td>

                                <td class="p-3">
                                    {{ date('j F', strtotime($donation['date'])) }}
                                </td>

                                <td class="p-3">
                                    €{{ number_format($donation['amount'], 2) }}
                                </td>

                                <td class="p-3">
                                    {{ $donation['type'] === 'monthly'
                                        ? 'Monthly payment'
                                        : 'One-time donation' }}
                                </td>

                                <td class="p-3">
                                    <button
                                        type="button"
                                        aria-label="Donation actions"
                                        disabled
                                        class="text-xl font-bold">

                                        &bull;&bull;&bull;
                                    </button>
                                </td>
                            </tr>
                        @endforeach

                    @empty
                        <tr>
                            <td colspan="5" class="p-6 text-center">
                                No donations found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>