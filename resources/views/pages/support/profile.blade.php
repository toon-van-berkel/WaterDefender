<div class="w-13/15 text-blue-950">
    <h1 class="mb-5 font-bold">Supporter information</h1>
    <div class="flex flex-col gap-6 rounded-lg bg-blue-950 p-7 text-white">
        <div class="flex flex-row gap-8">
            <div>
                <div class="flex h-26 w-26 items-center justify-center rounded-full bg-cyan-500 p-6 text-white">
                    <p>P</p>
                </div>
            </div>
            <div>
                <h2 class="font-semibold">{{ $supporter->name }}</h2>
                <p>Supporter since {{ $supporter->created_at->format('F j, Y') }}</p>
            </div>
        </div>
        <div class="flex flex-row gap-14">
            <p><strong>Email:</strong> {{ $supporter->email }}</p>
            <p><strong>Phone:</strong> {{ $supporter->phone ?? 'N/A' }}</p>
            <p><strong>Address:</strong> {{ $supporter->address ?? 'N/A' }}</p>
        </div>
    </div>
    <div class="mb-4">
        <div class="mt-4 flex w-full flex-row text-center">
            {{--            <div>--}}
            {{--                <p class="text-lg font-bold">${{ number_format($supporter->donations->sum('amount'), 2) }}</p>--}}
            {{--                <p>Total donated</p>--}}
            {{--            </div>--}}
            {{--            <div>--}}
            {{--                <p class="text-lg font-bold">{{ $supporter->donations->count() }}</p>--}}
            {{--                <p>Number of donations</p>--}}
            {{--            </div>--}}
            {{-- // NOTE: THIS IS DUMMY DATA PLEASE REPLACE THIS WITH REAL DATA WHEN IMPLEMENTED. --}}
            <div class="w-1/3 border-r border-blue-950 p-6">
                <p class="text-lg font-bold">$125</p>
                <p>Total donated</p>
            </div>
            <div class="w-1/3 border-r border-blue-950 p-6">
                <p class="text-lg font-bold">2</p>
                <p>Number of donations</p>
            </div>
            <div class="w-1/3 p-6">
                <p class="text-lg font-bold">$25</p>
                <p>Monthly</p>
            </div>
        </div>
    </div>
    <div>
        <h2 class="font-semibold">Past donations</h2>
        <div>
            <table class="w-full overflow-hidden rounded-lg border border-blue-950 text-left">
                <thead>
                    <tr>
                        <th class="p-4">Amount</th>
                        <th class="p-4">Type</th>
                        <th class="p-4">Date</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-t border-blue-950">
                        <td class="p-4">$25</td>
                        <td class="p-4">Monthly</td>
                        <td class="p-4">December 6, 2026</td>
                    </tr>
                    <tr class="border-t border-blue-950">
                        <td class="p-4">$100</td>
                        <td class="p-4">One time</td>
                        <td class="p-4">December 2, 2026</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
