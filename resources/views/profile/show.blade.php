<main class="mx-auto max-w-6xl px-6 py-12 text-body text-black">
    <h1 class="text-h3 font-bold text-prussian-blue sm:text-h2">Profile</h1>

    {{-- 1 column on phones/tablets, 2 columns (sidebar card + details) on desktop --}}
    <div class="mt-8 grid gap-8 lg:grid-cols-3">
        {{-- Left: picture, name, badges --}}
        <aside class="h-fit rounded-xl bg-white p-8 text-center shadow-lg">
            <img
                class="mx-auto size-28 rounded-full object-cover ring-4 ring-dark-turquoise/30 lg:size-32"
                src="{{ $avatarUrl }}"
                alt="{{ $username }}'s profile picture"
            />

            <p class="mt-4 text-h3 font-bold text-prussian-blue">{{ $username }}</p>

            <div class="mt-4 flex flex-wrap justify-center gap-2">
                @foreach ($badges as $badge)
                    <span class="rounded-full bg-dark-turquoise/15 px-3 py-1 text-caption text-prussian-blue">{{ $badge }}</span>
                @endforeach
            </div>
        </aside>

        {{-- Right: details (takes 2 of the 3 columns on desktop) --}}
        <div class="space-y-8 lg:col-span-2">
            {{-- Profile visibility --}}
            <section class="rounded-xl bg-white p-8 shadow-lg">
                <h2 class="text-h3 font-bold text-prussian-blue">Visibility</h2>

                <label class="mt-4 flex cursor-pointer items-center justify-between gap-4">
                    <span>
                        <span class="block font-semibold">Public profile</span>
                        <span class="text-caption text-black/60">Other supporters can see your username, picture and badges.</span>
                    </span>

                    {{-- toggle switch: the real checkbox is hidden, the styled spans react to it with "peer" --}}
                    <span class="relative shrink-0">
                        <input type="checkbox" wire:model.live="isPublic" class="peer sr-only" />
                        <span class="block h-7 w-12 rounded-full bg-heather transition peer-checked:bg-dark-turquoise"></span>
                        <span class="absolute top-1 left-1 size-5 rounded-full bg-white shadow transition peer-checked:translate-x-5"></span>
                    </span>
                </label>

                {{-- logic to show if the profile is public or private --}}
                @if ($isPublic)
                    <p class="mt-3 text-caption text-dark-turquoise">🌍 Your profile is <strong>public</strong>.</p>
                @else
                    <p class="mt-3 text-caption text-black/60">🔒 Your profile is <strong>private</strong>. Only you can see it.</p>
                @endif
            </section>

            {{-- Personal information (always private) --}}
            <section class="rounded-xl bg-white p-8 shadow-lg">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-h3 font-bold text-prussian-blue">Personal information</h2>
                    <span class="text-small text-black/60">🔒 Only visible to you</span>
                </div>

                <dl class="mt-6 grid gap-6 sm:grid-cols-2">
                    <div>
                        <dt class="text-caption font-semibold text-prussian-blue">Username</dt>
                        <dd class="mt-1">{{ $username }}</dd>
                        <a href="#" class="mt-2 inline-block text-caption text-dark-turquoise hover:underline">Change username</a>
                    </div>
                    <div>
                        <dt class="text-caption font-semibold text-prussian-blue">Email</dt>
                        <dd class="mt-1">{{ $email }}</dd>
                        <a href="#" class="mt-2 inline-block text-caption text-dark-turquoise hover:underline">Change email</a>
                    </div>
                </dl>
            </section>
        </div>
    </div>
</main>
