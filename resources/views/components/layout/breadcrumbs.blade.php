<div class="flex gap-1.5 font-semibold">
    @foreach ($paths as $key => $path)
        @if ($key !== 0)
            <p>&sol;</p>
        @endif
        <a
            class="{{ array_key_last($paths) === $key ? "text-primary-light font-bold" : "" }}"
            href="@for ($i = 0; $i <= $key; $i++){{ "/" . $paths[$i] }}@endfor"
        >
            {{ ucfirst($path) }}
        </a>
    @endforeach
</div>
