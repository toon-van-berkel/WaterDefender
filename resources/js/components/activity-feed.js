const pageSelector = '[data-activity-page]';
const pendingClass = 'activity-page__feed-wrap--pending';
const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

let pendingNavigation;

const isAtScrollTarget = (target) => {
    const scrollMargin = Number.parseFloat(getComputedStyle(target).scrollMarginBlockStart) || 0;

    return Math.abs(target.getBoundingClientRect().top - scrollMargin) < 1;
};

document.addEventListener('click', (event) => {
    if (!(event.target instanceof Element)) return;

    const button = event.target.closest('nav[data-scroll-target] button[wire\\:click]');
    const page = button?.closest(pageSelector);
    const feedWrap = page?.querySelector('.activity-page__feed-wrap');
    const targetSelector = button?.closest('nav[data-scroll-target]')?.dataset.scrollTarget;
    const scrollTarget = targetSelector ? document.querySelector(targetSelector) : null;

    if (!button || !feedWrap || !scrollTarget) return;

    feedWrap.classList.add(pendingClass);
    pendingNavigation = {
        page,
        feedWrap,
        hasUpdated: false,
        hasScrolled: reducedMotion.matches || isAtScrollTarget(scrollTarget),
    };
});

document.addEventListener('scrollend', () => {
    if (!pendingNavigation) return;

    pendingNavigation.hasScrolled = true;

    if (pendingNavigation.hasUpdated) {
        pendingNavigation.feedWrap.classList.remove(pendingClass);
        pendingNavigation = undefined;
    }
});

const registerLivewireHooks = () => {
    window.Livewire.hook('morphed', ({ el }) => {
        if (!el.matches(pageSelector) || !pendingNavigation || pendingNavigation.page !== el) return;

        pendingNavigation.hasUpdated = true;

        if (pendingNavigation.hasScrolled) {
            pendingNavigation.feedWrap.classList.remove(pendingClass);
            pendingNavigation = undefined;
        }
    });
};

if (window.Livewire) {
    registerLivewireHooks();
} else {
    document.addEventListener('livewire:init', registerLivewireHooks, { once: true });
}

document.addEventListener('livewire:navigating', () => {
    pendingNavigation?.feedWrap.classList.remove(pendingClass);
    pendingNavigation = undefined;
});
