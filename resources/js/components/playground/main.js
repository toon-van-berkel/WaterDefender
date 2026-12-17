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
    element?.setAttribute('tabindex', '-1');
    const status = wrapper?.querySelector('[data-playground-status]');
    if (status) status.textContent = '';
};

export async function initializePlayground(focusScene = false) {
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
        playgroundElement.setAttribute('tabindex', '0');

        if (focusScene) {
            playgroundElement.focus();
        }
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
    const stopButton = event.target.closest?.('[data-playground-stop]');

    if (stopButton) {
        const playButton = getPlayButton();
        destroyPlayground();
        playButton?.focus();
        return;
    }

    const playButton = event.target.closest?.('[data-playground-start]');

    if (!playButton) {
        return;
    }

    void initializePlayground(event.detail === 0);
});

document.addEventListener('livewire:navigate', destroyPlayground);

function showImpactObject(wrapper, id) {
    const button = [...wrapper.querySelectorAll('[data-impact-object]')].find(
        (object) => object.dataset.impactObject === id,
    );

    if (!button || button.getAttribute('aria-pressed') === 'true') {
        return;
    }

    for (const object of wrapper.querySelectorAll('[data-impact-object]')) {
        object.setAttribute('aria-pressed', String(object === button));
    }

    const unit = button.dataset.bottles === '1' ? 'bottle equivalent' : 'bottle equivalents';
    for (const title of wrapper.querySelectorAll('[data-impact-title]')) {
        title.textContent = `${button.dataset.name} · ${button.dataset.bottles} ${unit}`;
    }

    for (const fact of wrapper.querySelectorAll('[data-impact-fact]')) {
        fact.textContent = button.dataset.fact;
    }
}

document.addEventListener('playground:object', (event) => {
    const wrapper = event.target.closest('.impact-playground');

    if (wrapper) {
        showImpactObject(wrapper, event.detail.id);
    }
});

for (const eventName of ['click', 'focusin', 'pointerover']) {
    document.addEventListener(eventName, (event) => {
        const button = event.target.closest?.('[data-impact-object]');

        if (button) {
            showImpactObject(button.closest('.impact-playground'), button.dataset.impactObject);
        }
    });
}
