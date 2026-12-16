@props(['donations'])

<section class="donation-management__section" aria-labelledby="donation-history-title">
    <h2 id="donation-history-title">Donation history</h2>
    <div class="donation-management__table" role="region" aria-label="Donation history" tabindex="0">
        <table>
            <thead>
                <tr>
                    <th scope="col">Date</th>
                    <th scope="col">Amount</th>
                    <th scope="col">Type</th>
                    <th scope="col">Receipt</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($donations as $donation)
                    <tr wire:key="donation-{{ $donation['id'] }}">
                        <th scope="row">
                            <a
                                class="auth-link"
                                href="{{ route('dashboard.donations.show', $donation['id']) }}"
                                wire:navigate
                                ><time
                                    datetime="{{ $donation['date'] }}"
                                    >{{ date('j F Y', strtotime($donation['date'])) }}</time
                                ></a
                            >
                        </th>
                        <td>€{{ number_format($donation['amount'], 2) }}</td>
                        <td>
                            {{
                                $donation['type'] === 'monthly'
                                    ? 'Monthly payment'
                                    : 'One-time donation'
                            }}
                        </td>
                        <td>
                            @if ($donation['hasReceipt'])
                                <x-donations.download-receipt :donation="$donation['id']" />
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">No donations found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
