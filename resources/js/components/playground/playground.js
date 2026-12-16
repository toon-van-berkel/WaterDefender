import { createPlayground } from './playground/playground.engine.js';
import { createBoundaries } from './playground/playground.boundaries.js';
import { installInteractions } from './playground/playground.interactions.js';
import { installResize } from './playground/playground.resize.js';
import { configureObjectRegistry } from './objects/objects.registry.js';
import { createObjectManager } from './objects/objects.manager.js';
import { installObjectRenderer } from './objects/objects.renderer.js';

// Initialise and connect all playground modules.
export default function buildPlayground(donatedAmount) {
    const playgroundElement = document.getElementById('playground');

    if (!playgroundElement) {
        return;
    }

    const objectDefinitions = configureObjectRegistry(JSON.parse(playgroundElement.dataset.impactObjects));
    const playgroundState = createPlayground(playgroundElement);
    let interactions;

    const objects = createObjectManager(playgroundState, objectDefinitions, () => interactions?.release());
    const boundaries = createBoundaries(playgroundState, objects.bodies);

    interactions = installInteractions(playgroundState.engine, playgroundState.render, objects.bodies);

    const renderer = installObjectRenderer(playgroundState.render, objects.bodies);

    // Rebuild the boundaries and fit objects after resizing.
    const resize = installResize(playgroundState, (previousWidth, previousHeight) => {
        boundaries.build();
        objects.fit(previousWidth, previousHeight);

        objects.bodies.forEach(boundaries.contain);
    });

    boundaries.build();
    objects.setAmount(donatedAmount);
    playgroundState.start();

    return {
        destroy() {
            resize.destroy();
            interactions.destroy();
            renderer.destroy();
            boundaries.destroy();
            objects.destroy();
            playgroundState.destroy();
        },
    };
}
