<nav class="flex gap-1.5 font-semibold" aria-label="Breadcrumb">
    @foreach ($paths as $key => $path)
        @if ($key !== 0)
            <span aria-hidden="true">&sol;</span>
        @endif

        <a
            class="{{ array_key_last($paths) === $key ? 'text-primary-light font-bold' : '' }}"
            href="@for ($i = 0; $i <= $key; $i++){{ '/' . $paths[$i] }}@endfor"
            wire:navigate.hover
        >
            {{ ucfirst($path) }}
        </a>
    @endforeach
</nav>
