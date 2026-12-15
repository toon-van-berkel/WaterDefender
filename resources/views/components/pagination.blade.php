@php
    $scrollTo ??= 'body';
    $scrollIntoViewJsSnippet =
        $scrollTo !== false
            ? "(\$el.closest('{$scrollTo}') || document.querySelector('{$scrollTo}')).scrollIntoView()"
            : '';
@endphp

@if ($paginator->hasPages())
    <nav
        class="pagination"
        role="navigation"
        aria-label="Activity pages"
        @if (isset($scrollTarget)) data-scroll-target="{{ $scrollTarget }}" @endif
        aria-busy="false"
        wire:loading.attr="aria-busy"
        wire:target="gotoPage,nextPage,previousPage"
    >
        <p class="pagination__summary">Showing {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} of {{ $paginator->total() }} activities</p>

        <ul class="pagination__list">
            <li>
                @if ($paginator->onFirstPage())
                    <span class="pagination__control off-button button--size-sm" aria-disabled="true">Previous</span>
                @else
                    <button
                        class="pagination__control alt-button button--size-sm"
                        type="button"
                        wire:click="previousPage('{{ $paginator->getPageName() }}')"
                        x-on:click="{{ $scrollIntoViewJsSnippet }}"
                        wire:loading.attr="disabled"
                        wire:target="gotoPage,nextPage,previousPage"
                    >
                        Previous
                    </button>
                @endif
            </li>

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="pagination__ellipsis" aria-hidden="true">{{ $element }}</li>
                @elseif (is_array($element))
                    @foreach ($element as $page => $url)
                        <li wire:key="paginator-{{ $paginator->getPageName() }}-page-{{ $page }}">
                            @if ($page == $paginator->currentPage())
                                <span
                                    class="pagination__control main-button button--size-sm"
                                    aria-current="page"
                                    aria-label="Current page, {{ $page }}"
                                >
                                    {{ $page }}
                                </span>
                            @else
                                <button
                                    class="pagination__control alt-button button--size-sm"
                                    type="button"
                                    wire:click="gotoPage({{ $page }}, '{{ $paginator->getPageName() }}')"
                                    x-on:click="{{ $scrollIntoViewJsSnippet }}"
                                    wire:loading.attr="disabled"
                                    wire:target="gotoPage,nextPage,previousPage"
                                    aria-label="Go to page {{ $page }}"
                                >
                                    {{ $page }}
                                </button>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach

            <li>
                @if ($paginator->hasMorePages())
                    <button
                        class="pagination__control alt-button button--size-sm"
                        type="button"
                        wire:click="nextPage('{{ $paginator->getPageName() }}')"
                        x-on:click="{{ $scrollIntoViewJsSnippet }}"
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
