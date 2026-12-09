const root = document.documentElement;
const getPanel = () =>
    document.querySelector('[data-auth-transition] .wave-split__panel-shell');

const animate = async (state) => {
    root.dataset.authNavigation = state;

    await Promise.allSettled(
        (getPanel()?.getAnimations() ?? []).map(a => a.finished)
    );
};

const reset = () => delete root.dataset.authNavigation;

document.addEventListener('livewire:navigate', async (event) => {
    const { url, history } = event.detail;
    const state = root.dataset.authNavigation;

    if (history) return reset();
    if (state === 'entering') return;

    if (state === 'exiting') {
        event.preventDefault();
        return;
    }

    if (
        event.defaultPrevented ||
        !getPanel() ||
        url.origin !== location.origin ||
        url.pathname === location.pathname ||
        matchMedia('(max-width: 700px), (prefers-reduced-motion: reduce)').matches
    ) return;

    event.preventDefault();

    await animate('exiting');

    if (root.dataset.authNavigation !== 'exiting') return;

    root.dataset.authNavigation = 'entering';
    Livewire.navigate(url.href);
});

document.addEventListener('livewire:navigated', async () => {
    if (root.dataset.authNavigation === 'entering') {
        await animate('entering');
        reset();
    }
});