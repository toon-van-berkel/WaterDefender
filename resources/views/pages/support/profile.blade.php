<div class="w-13/15 text-blue-950">
    <h1 class="mb-5 font-bold">Supporter information</h1>
    <div class="flex flex-col gap-6 bg-blue-950 text-white rounded-lg p-7">
        <div class="flex flex-row gap-8">
            <div>
                <div class="bg-cyan-500 p-6 rounded-full w-26 h-26 flex items-center justify-center text-white">
                    <p>P</p>
                </div>
            </div>
            <div>
                <h2 class="font-semibold">{{$supporter->name}}</h2>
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
        <div class="flex flex-row mt-4 w-full text-center">
            {{--            <div>--}}
            {{--                <p class="text-lg font-bold">${{ number_format($supporter->donations->sum('amount'), 2) }}</p>--}}
            {{--                <p>Total donated</p>--}}
            {{--            </div>--}}
            {{--            <div>--}}
            {{--                <p class="text-lg font-bold">{{ $supporter->donations->count() }}</p>--}}
            {{--                <p>Number of donations</p>--}}
            {{--            </div>--}}
            <div class="border-r border-blue-950 p-6 w-1/3">
                <p class="text-lg font-bold">$125</p>
                <p>Total donated</p>
            </div>
            <div class="border-r border-blue-950 p-6 w-1/3">
                <p class="text-lg font-bold">2</p>
                <p>Number of donations</p>
            </div>
            <div class="p-6 w-1/3">
                <p class="text-lg font-bold">$25</p>
                <p>Monthly</p>
            </div>
        </div>
    </div>
    <div>
        <h2 class="font-semibold">Past donations</h2>
        <div>
            <table class="w-full text-left border border-blue-950 rounded-lg overflow-hidden">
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
