import Matter from 'matter-js';

export function hasSizeChanged(previousWidth, previousHeight, width, height) {
    const hasValidDimensions = width > 0 && height > 0;
    const dimensionsChanged = width !== previousWidth || height !== previousHeight;

    return hasValidDimensions && dimensionsChanged;
}

// Synchronize the canvas with its container and notify the simulation.
export function installResize(playground, onResize) {
    let lastWidth = playground.width;
    let lastHeight = playground.height;

    const observer = new ResizeObserver(() => {
        const { playground: element, render } = playground;
        const width = element.clientWidth;
        const height = element.clientHeight;

        // Ignore hidden containers and unchanged dimensions.
        if (!hasSizeChanged(lastWidth, lastHeight, width, height)) {
            return;
        }

        Matter.Render.setSize(render, width, height);
        onResize(lastWidth, lastHeight);
        lastWidth = width;
        lastHeight = height;
    });

    observer.observe(playground.playground);

    return {
        destroy() {
            observer.disconnect();
        },
    };
}
