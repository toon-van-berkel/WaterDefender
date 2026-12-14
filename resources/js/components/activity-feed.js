const pageSelector = '[data-activity-page]';
const paginationSelector = 'nav[data-scroll-target] button[wire\\:click]';
const revealedClass = 'activity-page__item--revealed';
const headingRevealedClass = 'activity-page__day-title--revealed';
const readyClass = 'activity-feed-animation-ready';
const observingClass = 'activity-page__feed--observing';
const pendingClass = 'activity-page__feed--pending';
const revealingClass = 'activity-page__feed--revealing';
const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

let observer;
let activeFeed;
let pendingNavigation;

const clearFeed = (feed) => {
    observer?.disconnect();
    observer = undefined;
    document.documentElement.classList.remove(readyClass);
    feed.classList.remove(observingClass, pendingClass, revealingClass);
    feed.querySelectorAll(`.${revealedClass}`).forEach((item) => item.classList.remove(revealedClass));
    feed.querySelectorAll(`.${headingRevealedClass}`).forEach((heading) =>
        heading.classList.remove(headingRevealedClass),
    );
};

const reveal = (item) => {
    item.closest('.activity-page__day')
        ?.querySelector('.activity-page__day-title')
        ?.classList.add(headingRevealedClass);
    item.classList.add(revealedClass);
};

const startFeed = (feed) => {
    activeFeed = feed;
    pendingNavigation = undefined;
    clearFeed(feed);

    if (reducedMotion.matches || !('IntersectionObserver' in window)) return;

    document.documentElement.classList.add(readyClass);
    feed.classList.add(observingClass, revealingClass);

    try {
        const feedObserver = new IntersectionObserver((entries) => {
            entries
                .filter((entry) => entry.isIntersecting)
                .sort((first, second) => first.boundingClientRect.top - second.boundingClientRect.top)
                .forEach((entry) => {
                    reveal(entry.target);
                    feedObserver.unobserve(entry.target);
                });
        });
        observer = feedObserver;

        feed.querySelectorAll('.activity-page__item').forEach((item) => feedObserver.observe(item));
    } catch {
        clearFeed(feed);
    }
};

const initialize = () => {
    const feed = document.querySelector(`${pageSelector} [data-activity-results]`);

    if (feed && feed !== activeFeed) startFeed(feed);
};

const isAtScrollTarget = (target) => {
    const scrollMargin = Number.parseFloat(getComputedStyle(target).scrollMarginBlockStart) || 0;

    return Math.abs(target.getBoundingClientRect().top - scrollMargin) < 1;
};

document.addEventListener('click', (event) => {
    if (!(event.target instanceof Element)) return;

    const button = event.target.closest(paginationSelector);
    const page = button?.closest(pageSelector);
    const feed = page?.querySelector('[data-activity-results]');
    const targetSelector = button?.closest('nav[data-scroll-target]')?.dataset.scrollTarget;
    const scrollTarget = targetSelector ? document.querySelector(targetSelector) : null;

    if (!button || !feed || !scrollTarget) return;

    observer?.disconnect();
    feed.classList.remove(revealingClass);
    feed.classList.add(pendingClass, observingClass);
    pendingNavigation = {
        page,
        feed,
        hasUpdated: false,
        hasScrolled: reducedMotion.matches || isAtScrollTarget(scrollTarget),
    };
});

document.addEventListener('scrollend', () => {
    if (!pendingNavigation) return;

    pendingNavigation.hasScrolled = true;

    if (pendingNavigation.hasUpdated) startFeed(pendingNavigation.feed);
});

const registerLivewireHooks = () => {
    window.Livewire.hook('morphed', ({ el }) => {
        if (!el.matches(pageSelector)) return;

        const feed = el.querySelector('[data-activity-results]');

        if (!feed) return;

        if (pendingNavigation?.page === el) {
            pendingNavigation.feed = feed;
            pendingNavigation.hasUpdated = true;

            if (pendingNavigation.hasScrolled) {
                startFeed(feed);
            } else {
                feed.classList.add(pendingClass, observingClass);
            }

            return;
        }

        startFeed(feed);
    });
};

const cleanup = () => {
    if (activeFeed) clearFeed(activeFeed);

    activeFeed = undefined;
    pendingNavigation = undefined;
};

if (window.Livewire) {
    registerLivewireHooks();
} else {
    document.addEventListener('livewire:init', registerLivewireHooks, { once: true });
}

document.addEventListener('livewire:navigating', cleanup);
document.addEventListener('livewire:navigated', initialize);

reducedMotion.addEventListener('change', (event) => {
    if (event.matches && activeFeed) clearFeed(activeFeed);
});

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initialize, { once: true });
} else {
    initialize();
}
