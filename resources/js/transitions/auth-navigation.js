const root = document.documentElement;
const panel = () => document.querySelector('[data-auth-transition] .wave-split__panel-shell');
const reducedMotion = matchMedia('(max-width: 700px), (prefers-reduced-motion: reduce)');

const reset = () => delete root.dataset.authNavigation;

const animate = async (state) => {
    root.dataset.authNavigation = state;

    await Promise.allSettled(
        (panel()?.getAnimations() ?? []).map(animation => animation.finished)
    );
};

document.addEventListener('livewire:navigate', async event => {
    const { url, history } = event.detail;
    const state = root.dataset.authNavigation;

    if (history) return reset();

    if (state === 'exiting') return event.preventDefault();

    if (
        state === 'entering' ||
        event.defaultPrevented ||
        !panel() ||
        reducedMotion.matches ||
        url.origin !== location.origin ||
        url.pathname === location.pathname
    ) return;

    event.preventDefault();

    await animate('exiting');

    if (root.dataset.authNavigation !== 'exiting') return;

    root.dataset.authNavigation = 'entering';
    Livewire.navigate(url.href);
});

document.addEventListener('livewire:navigated', async () => {
    if (root.dataset.authNavigation !== 'entering') return;

    await animate('entering');
    reset();
});