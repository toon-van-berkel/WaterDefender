<main class="mx-auto max-w-3xl px-6 py-12">
    <section class="rounded-xl bg-white p-6 shadow sm:flex sm:items-center sm:gap-6">
        {{-- profile picture (placeholder for now) --}}
        <img class="mx-auto block size-16 rounded-full object-cover sm:mx-0 sm:shrink-0" src="{{ $avatarUrl }}" alt="{{ $username }}'s profile picture" />

        <div class="mt-4 text-center sm:mt-0 sm:text-left">
            {{-- username--}}
            <h1 class="text-2xl font-bold">{{ $username }}</h1>
                {{-- badges --}}
            <div class="mt-2 flex flex-wrap justify-center gap-2 sm:justify-start">
                @foreach ($badges as $badge)
                    <span class="rounded-full bg-blue-100 px-3 py-1 text-sm text-blue-800">{{ $badge }}</span>
                @endforeach
            </div>
        </div>
    </section>
            {{-- Profile visibility --}}
    <section class="mt-6 rounded-xl bg-white p-6 shadow">
        <h2 class="text-lg font-semibold">Profile visibility</h2>

        <label class="mt-4 flex cursor-pointer items-center gap-3">
            <input type="checkbox" wire:model.live="isPublic" class="h-5 w-5" />
            <span>Make my profile public</span>
        </label>
            {{--logic to show if the profile is public or private--}}
        @if ($isPublic)
            <p class="mt-3 text-sm text-green-700">🌍 Your profile is <strong>public</strong>. Other supporters can see your username, picture and badges.</p>
        @else
            <p class="mt-3 text-sm text-gray-600">🔒 Your profile is <strong>private</strong>. Only you can see it.</p>
        @endif
    </section>
            {{-- Personal information section --}}
    <section class="mt-6 rounded-xl border border-dashed border-gray-300 bg-gray-50 p-6">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-semibold">Personal information</h2>
            <span class="text-xs text-gray-500">🔒 Only visible to you</span>
        </div>

        <dl class="mt-4 space-y-2">
            <div>
                <dt class="text-sm text-gray-500">Email</dt>
                <dd>{{ $email }}</dd>
            </div>
        </dl>
    </section>
</main>
