<section class="activity-page" aria-labelledby="activity-page-title" data-activity-page>
    <header class="activity-page__header">
        <h1 id="activity-page-title">Recent activity</h1>
        <p>See what has been happening with accounts and donations.</p>
    </header>

    <div class="activity-page__filters" role="search" aria-label="Filter activity">
        <div class="activity-page__field">
            <label for="activity-search">Search activity</label>
            <input
                id="activity-search"
                type="search"
                class="form-control"
                wire:model.live.debounce.300ms="search"
                wire:loading.attr="disabled"
                wire:target="search,typeFilter,clearFilters,gotoPage,nextPage,previousPage"
                placeholder="Search people, donors or activity"
                autocomplete="off"
            />
        </div>

        <div class="activity-page__field">
            <label for="activity-type">Activity type</label>
            <select
                id="activity-type"
                class="form-control"
                wire:model.live="typeFilter"
                wire:loading.attr="disabled"
                wire:target="search,typeFilter,clearFilters,gotoPage,previousPage,nextPage"
            >
                <option value="">All activity</option>
                @foreach ($activityTypes as $event => $label)
                    <option value="{{ $event }}">{{ $label }}</option>
                @endforeach
            </select>
        </div>

        @if ($search !== '' || $typeFilter !== '')
            <button
                class="alt-button"
                type="button"
                wire:click="clearFilters"
                wire:loading.attr="disabled"
                wire:target="clearFilters"
            >
                Clear filters
            </button>
        @endif
    </div>

    <div
        class="activity-page__feed-wrap"
        aria-busy="false"
        wire:loading.attr="aria-busy"
        wire:target="search,typeFilter,clearFilters,gotoPage,nextPage,previousPage"
    >
        <p class="activity-page__loading activity-page__loading--idle" role="status" wire:loading.class.remove="activity-page__loading--idle" wire:target="search,typeFilter,clearFilters,gotoPage,nextPage,previousPage">Updating activity…</p>
        <div
            data-activity-results
            wire:key="activity-results-{{ md5($search . '|' . $typeFilter . '|' . $activities->currentPage()) }}"
            x-init="$el.classList.add('activity-page__feed--ready', 'activity-page__feed--revealing')"
            @if ($activities->count() > 0) data-has-timeline @endif
            aria-live="polite"
            wire:target="search,typeFilter,clearFilters,gotoPage,nextPage,previousPage"
            class="activity-page__feed"
        >
            @php($activityIndex = 0)
            @forelse ($activityGroups as $date => $items)
                <section
                    class="activity-page__day"
                    aria-labelledby="activity-day-{{ $loop->index }}"
                    wire:key="activity-day-{{ $date }}"
                >
                    <h2
                        class="activity-page__day-title"
                        id="activity-day-{{ $loop->index }}"
                        style="--activity-stagger-index: {{ min($activityIndex, 8) }}"
                        x-intersect.once="$el.classList.add('activity-page__day-title--revealed')"
                    >
                        @if ($date === 'unknown')
                            Date unavailable
                        @else
                            @php($day = \Illuminate\Support\Carbon::parse($date))
                            {{
                                $day->isToday()
                                    ? 'Today'
                                    : ($day->isYesterday()
                                        ? 'Yesterday'
                                        : $day->format('l, F j, Y'))
                            }}
                        @endif
                    </h2>

                    <ol class="activity-page__list">
                        @foreach ($items as $item)
                            @php($activity = $item['activity'])
                            @php($presentation = $item['presentation'])
                            <li
                                class="activity-page__item"
                                wire:key="activity-{{ $activity->id }}"
                                style="--activity-stagger-index: {{ min($activityIndex++, 8) }}"
                                x-intersect.once="$el.classList.add('activity-page__item--revealed')"
                            >
                                <span class="activity-page__icon" aria-hidden="true">
                                    <x-icon :name="$presentation['icon']" size="20" />
                                </span>
                                <article class="activity-page__entry card">
                                    <div class="activity-page__content">
                                        <h3 class="activity-page__title">{{ $presentation['title'] }}</h3>
                                        <p class="activity-page__description">{{ $presentation['description'] }}</p>
                                    </div>
                                    <time
                                        class="activity-page__time"
                                        @if ($activity->created_at) datetime="{{ $activity->created_at->toIso8601String() }}" @endif
                                    >
                                        {{
                                            $activity->created_at?->format('g:i A') ??
                                                'Time unavailable'
                                        }}
                                    </time>
                                </article>
                            </li>
                        @endforeach
                    </ol>
                </section>
            @empty
                <p class="activity-page__empty card">No activities match your search.</p>
            @endforelse
        </div>
    </div>

    <x-pagination
        :paginator="$activities"
        label="activities"
        navigation-label="Activity pages"
        scroll-to="#activity-page-title"
        scroll-target="#activity-page-title"
    />
</section>
