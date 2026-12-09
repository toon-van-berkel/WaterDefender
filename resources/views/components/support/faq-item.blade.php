@props(['question'])

<details class="group border-b border-[#B3C3CB] py-5">
    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-lg font-bold text-[#003755]">
        {{ $question }}

        <span class="text-2xl transition-transform group-open:rotate-45" aria-hidden="true"> + </span>
    </summary>

    <div class="pt-4 leading-relaxed text-[#000000]">{{ $slot }}</div>
</details>
