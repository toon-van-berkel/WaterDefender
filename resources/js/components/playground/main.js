import buildPlayground from './playground';

let playgroundInstance = null;
let pendingResizeObserver = null;

// Create one instance when the playground has valid dimensions.
export function initializePlayground() {
    if (playgroundInstance) {
        return;
    }

    destroyPlayground();

    const playgroundElement = document.getElementById('playground');
    const playButton = document.querySelector('[data-playground-start]');
    const donatedAmount = Number(playgroundElement?.dataset.donatedAmount);

    if (!playgroundElement || !Number.isSafeInteger(donatedAmount) || donatedAmount < 0) {
        return;
    }

    playButton?.setAttribute('hidden', '');
    playgroundElement.closest('.playground-wrapper')?.classList.add('is-playing');
    document.querySelector('.playground-hint')?.removeAttribute('hidden');

    // Wait until a hidden playground has measurable dimensions.
    if (playgroundElement.clientWidth <= 0 || playgroundElement.clientHeight <= 0) {
        pendingResizeObserver = new ResizeObserver(() => {
            if (!playgroundElement.isConnected) {
                destroyPlayground();

                return;
            }

            if (playgroundElement.clientWidth > 0 && playgroundElement.clientHeight > 0) {
                initializePlayground();
            }
        });

        pendingResizeObserver.observe(playgroundElement);

        return;
    }

    playgroundInstance = buildPlayground(donatedAmount);
}

// Release the current instance and any pending initialisation.
export function destroyPlayground() {
    if (pendingResizeObserver) {
        pendingResizeObserver.disconnect();
        pendingResizeObserver = null;
    }

    if (!playgroundInstance) {
        return;
    }

    playgroundInstance.destroy();
    playgroundInstance = null;
}

document.querySelector('[data-playground-start]')?.addEventListener('click', initializePlayground, { once: true });
