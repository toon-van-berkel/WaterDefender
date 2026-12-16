@props([
    'paginator',
    'label' => 'results',
    'navigationLabel' => 'Pagination',
    'scrollTo' => null,
    'scrollTarget' => null,
])

@if ($paginator->hasPages())
    <nav
        class="pagination"
        aria-label="{{ $navigationLabel }}"
        @if ($scrollTarget) data-scroll-target="{{ $scrollTarget }}" @endif
        @if ($scrollTo) x-on:click="if ($event.target.closest('button')) document.querySelector(@js($scrollTo))?.scrollIntoView()" @endif
        aria-busy="false"
        wire:loading.attr="aria-busy"
        wire:target="gotoPage,nextPage,previousPage"
    >
        <p class="pagination__summary">Showing {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} of {{ $paginator->total() }} {{ $label }}</p>

        <ul class="pagination__list">
            <li>
                @if ($paginator->onFirstPage())
                    <span class="pagination__control off-button button--size-sm" aria-disabled="true">Previous</span>
                @else
                    <button
                        class="pagination__control alt-button button--size-sm"
                        type="button"
                        wire:click="previousPage('{{ $paginator->getPageName() }}')"
                        wire:loading.attr="disabled"
                        wire:target="gotoPage,nextPage,previousPage"
                    >
                        Previous
                    </button>
                @endif
            </li>

            @foreach ($paginator->linkCollection()->slice(1, -1) as $link)
                @if (!isset($link['page']))
                    <li class="pagination__ellipsis" aria-hidden="true">{{ $link['label'] }}</li>
                @else
                    <li wire:key="paginator-{{ $paginator->getPageName() }}-page-{{ $link['page'] }}">
                        @if ($link['active'])
                            <span
                                class="pagination__control main-button button--size-sm"
                                aria-current="page"
                                aria-label="Current page, {{ $link['page'] }}"
                                >{{ $link['page'] }}</span
                            >
                        @else
                            <button
                                class="pagination__control alt-button button--size-sm"
                                type="button"
                                wire:click="gotoPage({{ $link['page'] }}, '{{ $paginator->getPageName() }}')"
                                wire:loading.attr="disabled"
                                wire:target="gotoPage,nextPage,previousPage"
                                aria-label="Go to page {{ $link['page'] }}"
                            >
                                {{ $link['page'] }}
                            </button>
                        @endif
                    </li>
                @endif
            @endforeach

            <li>
                @if ($paginator->hasMorePages())
                    <button
                        class="pagination__control alt-button button--size-sm"
                        type="button"
                        wire:click="nextPage('{{ $paginator->getPageName() }}')"
                        wire:loading.attr="disabled"
                        wire:target="gotoPage,nextPage,previousPage"
                    >
                        Next
                    </button>
                @else
                    <span class="pagination__control off-button button--size-sm" aria-disabled="true">Next</span>
                @endif
            </li>
        </ul>
    </nav>
@endif
