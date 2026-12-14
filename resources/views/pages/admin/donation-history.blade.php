<main aria-labelledby="donation-history-title">
    <header class="mb-6">
        <h1 id="donation-history-title" class="text-3xl font-bold">
            Donation history: {{ $supporter->name }}
        </h1>
        <p class="text-sm">{{ $supporter->email }}</p>

        @if ($supporter->trashed())
            <p role="status" class="mt-2 font-bold text-red-700">
                Account deleted on {{ $supporter->deleted_at->format('j F Y') }}
            </p>
        @endif
    </header>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[600px] text-left text-sm">
            <thead class="bg-[#003755] text-white">
            <tr>
                <th scope="col" class="p-3">Date</th>
                <th scope="col" class="p-3">Amount</th>
                <th scope="col" class="p-3">Type</th>
                <th scope="col" class="p-3">Payment method</th>
                <th scope="col" class="p-3">Stripe</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($donations as $donation)
                <tr wire:key="donation-{{ $donation->id }}" class="border-b border-[#B3C3CB]">
                    <td class="p-3">{{ $donation->created_at->format('j F Y, H:i') }}</td>
                    <td class="p-3">€{{ number_format((float) $donation->amount, 2) }}</td>
                    <td class="p-3">
                        {{ $donation->type === 'monthly' ? 'Monthly payment' : 'One-time donation' }}
                    </td>
                    <td class="p-3">{{ ucfirst($donation->payment_method) }}</td>
                    <td class="p-3">
                        @if ($url = $donation->stripeDashboardUrl())
                            <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="underline">
                                View in Stripe
                            </a>
                            @else
                                &mdash;
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="p-6 text-center">No donations found.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</main>
