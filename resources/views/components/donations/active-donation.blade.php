@props(['monthlyAmount'])

<section>
    <p class="text-sm font-bold text-[#01CBE1]">Donation overview</p>

    <h2 class="text-3xl font-bold">Your Active Donations</h2>

    <p class="mt-2 mb-6 text-sm text-black">View and manage your active donations. Keep track of your recurring contributions and manage your monthly donation amount.</p>

    <!-- Monthly donation card -->
    <div class="mb-8 rounded-xl border border-[#003755] bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-center gap-6">
            <div class="flex h-16 w-16 items-center justify-center rounded-xl bg-[#B3C3CB]">
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="h-9 w-9"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="2"
                >
                    <rect x="3" y="5" width="18" height="16" rx="2" />

                    <path d="M16 3v4M8 3v4M3 10h18" />
                </svg>
            </div>

            <div>
                <p class="text-sm font-bold">Active monthly donation</p>

                <div class="flex flex-wrap items-center gap-4">
                    <div>
                        <span class="text-4xl font-bold"> €{{ number_format($monthlyAmount, 2) }} </span>

                        <span class="text-sm"> /month </span>
                    </div>

                    @if ($monthlyAmount > 0)
                        <span class="rounded-full bg-[#01CBE1] px-3 py-1 text-xs font-bold"> Active </span>

                    @else
                        <span class="rounded-full bg-[#B3C3CB] px-3 py-1 text-xs font-bold"> Inactive </span>
                    @endif
                </div>

                <div class="mt-4 flex flex-wrap gap-3">
                    <button
                        type="button"
                        disabled
                        class="rounded bg-[#003755] px-6 py-2 text-sm text-white disabled:opacity-50"
                    >
                        Change amount
                    </button>

                    <button
                        type="button"
                        disabled
                        class="rounded border border-[#003755] px-6 py-2 text-sm disabled:opacity-50"
                    >
                        Pause
                    </button>

                    <button
                        type="button"
                        disabled
                        class="rounded border border-[#003755] px-6 py-2 text-sm disabled:opacity-50"
                    >
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>
