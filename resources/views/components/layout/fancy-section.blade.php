@props (['topBgColorClass', 'bottomBgColorClass', 'imageUrl'])

<div class="grid max-h-96 grid-cols-1 grid-rows-2 overflow-y-hidden">
    <img
        class="object-cove col-span-2 col-start-1 row-span-5 row-start-1 h-fit w-full object-cover object-center"
        src="{{ $imageUrl }}"
    />
    <!-- Curved top to the section above this image -->
    <div
        class="{{ $topBgColorClass }} col-span-1 col-start-1 row-span-1 row-start-1 mb-auto h-8 w-full rounded-4xl rounded-t-none"
    ></div>
    <!-- Curved top to the section beneeth this image -->
    <div
        class="{{ $bottomBgColorClass }} col-span-1 col-start-1 row-span-1 row-start-2 mt-auto h-8 w-full rounded-4xl rounded-b-none"
    ></div>
</div>
