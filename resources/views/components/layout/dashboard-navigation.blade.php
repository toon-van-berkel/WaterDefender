@php
    $sections = [
        'General' => [
            ['Overview', 'overview', 'dashboard'],
            ['Profile', 'person', 'dashboard.profile'],
            ['Donations', 'hand-heart', 'dashboard.donations'],
        ],
    ];
@endphp

@foreach ($sections as $section => $items)
    <section aria-labelledby="{{ $idPrefix ?? 'navigation' }}-{{ Str::slug($section) }}">
        <h3 class="sidebar-label" id="{{ $idPrefix ?? 'navigation' }}-{{ Str::slug($section) }}">{{ $section }}</h3>
        <ul>
            @foreach ($items as [$label, $icon, $route])
                @if (Route::has($route))
                    <li>
                        <a
                            href="{{ route($route) }}"
                            wire:navigate
                            title="{{ $label }}"
                            @if (request()->routeIs($route)) aria-current="page" @endif
                        >
                            @if ($showIcons ?? true)
                                <x-icon :name="$icon" aria-hidden="true" />
                            @endif
                            <span class="sidebar-label">{{ $label }}</span>
                        </a>
                    </li>
                @endif
            @endforeach
        </ul>
    </section>
@endforeach
