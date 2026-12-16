<nav class="site-breadcrumbs__nav" aria-label="Breadcrumb">
    <ol class="site-breadcrumbs__list">
        @foreach ($paths as $key => $path)
            @php
                $label = ctype_digit($path) && ($paths[$key - 1] ?? null) === 'donations' ? 'Donation ' . $path : ucfirst($path);
            @endphp
            <li class="site-breadcrumbs__item">
                @if ($key !== 0)
                    <span class="site-breadcrumbs__separator" aria-hidden="true">/</span>
                @endif

                @if (array_key_last($paths) === $key)
                    <span class="site-breadcrumbs__current" aria-current="page">{{ $label }}</span>
                @else
                    <a
                        class="site-breadcrumbs__link"
                        href="@for ($i = 0; $i <= $key; $i++){{ '/' . $paths[$i] }}@endfor"
                        wire:navigate.hover
                    >
                        {{ $label }}
                    </a>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
