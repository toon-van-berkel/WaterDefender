<div class="w-full text-blue-950">
    <h1 class="mb-10 font-bold">Search supporter</h1>
    <div class="w-full flex flex-row gap-3">
        <input class="border border-blue-950 rounded-lg p-3 w-4/6" type="text" wire:model.live.debounce.300ms="search" placeholder="search supporter by email or name"
               value="{{$search ?? ''}}">
        <button wire:click="$refresh" class="w-1/5 p-3 bg-cyan-500 text-white rounded-lg">Search</button>
    </div>
    <div class="overflow-hidden mt-10">

        <table class="w-13/15 text-left">
            <thead>
            <tr>
                <th class="p-4">Name</th>
                <th class="p-4">Email</th>
                <th class="p-4">Action</th>
            </tr>
            </thead>

            <tbody>
            @forelse ($supporters as $supporter)
                <tr class="border-t border-blue-950">
                    <td class="p-4">{{ $supporter->name }}</td>
                    <td class="p-4">{{ $supporter->email }}</td>
                    <td class="p-4">
                        <a href="{{ route('supporter.profile', ['supporter' => $supporter->id]) }}"
                           class="text-cyan-500 hover:underline">
                            View profile
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="p-4 text-center">
                        No supporters found.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>

    </div>





</div>
