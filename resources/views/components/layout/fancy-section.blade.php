@props (['topBgColorClass', 'bottomBgColorClass', 'imageUrl'])

<div class="grid max-h-48 grid-cols-1 grid-rows-2 overflow-y-hidden">
    <img
        class="object-cove col-span-2 col-start-1 row-span-5 row-start-1 h-fit w-full object-cover object-center"
        src="{{ $imageUrl }}"
    />
    <!-- Curved top to the section above this image -->
    <div
        class="bg-{{ $topBgColorClass }} squircle col-span-1 col-start-1 row-span-1 row-start-1 mb-auto h-8 w-full rounded-b-4xl shadow-{{ $bottomBgColorClass }}"
    ></div>
    <!-- Curved top to the section beneeth this image -->
    <div
        class="bg-{{ $bottomBgColorClass }} squircle col-span-1 col-start-1 row-span-1 row-start-2 mt-auto h-8 w-full rounded-t-4xl shadow-md shadow-{{ $bottomBgColorClass }}"
    ></div>
</div>
