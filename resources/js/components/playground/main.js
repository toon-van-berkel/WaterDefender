let playgroundInstance = null;
let pendingResizeObserver = null;
let pendingImport = null;
let lifecycleGeneration = 0;
let activeElement = null;

const getPlayground = () => document.getElementById('playground');

const getPlayButton = (element = getPlayground()) =>
    element?.closest('.playground-wrapper')?.querySelector('[data-playground-start]');

const resetPlaygroundUi = (element = activeElement) => {
    const wrapper = element?.closest('.playground-wrapper');

    getPlayButton(element)?.removeAttribute('hidden');
    wrapper?.classList.remove('is-playing');
    wrapper?.querySelector('.playground-hint')?.setAttribute('hidden', '');
};

export async function initializePlayground() {
    const playgroundElement = getPlayground();
    const playButton = getPlayButton(playgroundElement);
    const donatedAmount = Number(playgroundElement?.dataset.donatedAmount);
    const generation = lifecycleGeneration;

    if (playgroundInstance || pendingImport || !playgroundElement || !playButton) {
        return;
    }

    if (!Number.isSafeInteger(donatedAmount) || donatedAmount < 0) {
        return;
    }

    playButton?.setAttribute('hidden', '');
    playgroundElement.closest('.playground-wrapper')?.classList.add('is-playing');
    document.querySelector('.playground-hint')?.removeAttribute('hidden');

    if (playgroundElement.clientWidth <= 0 || playgroundElement.clientHeight <= 0) {
        pendingResizeObserver = new ResizeObserver(() => {
            if (generation !== lifecycleGeneration || !playgroundElement.isConnected) {
                destroyPlayground();

                return;
            }

            if (playgroundElement.clientWidth > 0 && playgroundElement.clientHeight > 0) {
                void initializePlayground();
            }
        });

        pendingResizeObserver.observe(playgroundElement);

        return;
    }

    const importPromise = import('./playground.js');
    pendingImport = importPromise;

    try {
        const { default: buildPlayground } = await importPromise;

        if (
            generation !== lifecycleGeneration ||
            !playgroundElement.isConnected ||
            getPlayground() !== playgroundElement
        ) {
            return;
        }

        pendingResizeObserver?.disconnect();
        pendingResizeObserver = null;
        playgroundInstance = buildPlayground(donatedAmount);
        activeElement = playgroundElement;
    } catch {
        if (generation === lifecycleGeneration) {
            resetPlaygroundUi(playgroundElement);
        }
    } finally {
        if (pendingImport === importPromise) {
            pendingImport = null;
        }
    }
}

export function destroyPlayground() {
    lifecycleGeneration += 1;

    pendingImport = null;

    if (pendingResizeObserver) {
        pendingResizeObserver.disconnect();
        pendingResizeObserver = null;
    }

    if (!playgroundInstance) {
        resetPlaygroundUi();
        activeElement = null;

        return;
    }

    playgroundInstance.destroy();
    playgroundInstance = null;
    resetPlaygroundUi();
    activeElement = null;
}

document.addEventListener('click', (event) => {
    const playButton = event.target.closest?.('[data-playground-start]');

    if (!playButton) {
        return;
    }

    void initializePlayground();
});

document.addEventListener('livewire:navigate', destroyPlayground);
