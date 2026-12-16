import Matter from 'matter-js';
import { denseSceneBudget } from '../core/playground.budget.js';
import { createPlaygroundObject } from './objects.factory.js';
import { MAX_PLAYGROUND_BODIES } from './objects.registry.js';
import { groupObjects } from './grouping/grouping.js';

const { Body, Composite } = Matter;

export function createObjectManager(playgroundState, objectDefinitions, beforeRemove = () => {}) {
    const { engine } = playgroundState;
    const bodies = [];
    let lastAmount = 0;
    let lastBudget = 0;
    let compressed = false;

    function calculateObjectScale(objectDefinition) {
        const sceneScale = Math.min(1, Math.max(0.85, playgroundState.width / 420), playgroundState.height / 250);
        return (objectDefinition.visualSize / Math.max(objectDefinition.width, objectDefinition.height)) * sceneScale;
    }

    function spawnObject(objectDefinition, quantity, index, total) {
        const columns = Math.max(1, Math.ceil(Math.sqrt((total * playgroundState.width) / playgroundState.height)));
        const rows = Math.ceil(total / columns);
        const x = (((index % columns) + 0.5 + (Math.random() - 0.5) * 0.6) / columns) * playgroundState.width;
        const y = ((Math.floor(index / columns) + 0.5 + (Math.random() - 0.5) * 0.6) / rows) * playgroundState.height;
        const scale = calculateObjectScale(objectDefinition);
        const angle = (Math.random() - 0.5) * 0.5;
        const body = createPlaygroundObject(objectDefinition, { x, y, scale, angle, quantity });

        Body.setVelocity(body, { x: (Math.random() - 0.5) * 0.5, y: (Math.random() - 0.5) * 0.5 });
        Composite.add(engine.world, body);
        bodies.push(body);
    }

    // Release active interactions and clear the shared body array.
    function removeAllObjects() {
        beforeRemove();

        Composite.remove(engine.world, bodies);
        bodies.length = 0;
    }

    // Rebuild the scene for a new bottle amount.
    function setAmount(amount) {
        if (!Number.isSafeInteger(amount) || amount < 0) {
            return false;
        }

        let groups = groupObjects(amount, objectDefinitions, Math.max(MAX_PLAYGROUND_BODIES, objectDefinitions.length));
        compressed = groups.some(({ quantity }) => quantity > 1);
        lastAmount = amount;
        lastBudget = denseSceneBudget(playgroundState.width, playgroundState.height, objectDefinitions.length);

        if (compressed) {
            groups = groupObjects(amount, objectDefinitions, lastBudget);
        }

        removeAllObjects();

        for (let index = groups.length - 1; index > 0; index--) {
            const other = Math.floor(Math.random() * (index + 1));
            [groups[index], groups[other]] = [groups[other], groups[index]];
        }

        groups.forEach(({ type, quantity }, index) => spawnObject(type, quantity, index, groups.length));

        return true;
    }

    function fit(previousWidth, previousHeight) {
        if (
            compressed &&
            lastBudget !== denseSceneBudget(playgroundState.width, playgroundState.height, objectDefinitions.length)
        ) {
            setAmount(lastAmount);
            return;
        }

        for (const body of bodies) {
            const renderMetadata = body.plugin.render;
            const objectDefinition = body.plugin.object.definition;

            Body.setPosition(body, {
                x: (body.position.x / previousWidth) * playgroundState.width,
                y: (body.position.y / previousHeight) * playgroundState.height,
            });

            // Scale relative to the current size to prevent cumulative distortion.
            const factor = calculateObjectScale(objectDefinition) / renderMetadata.scale;

            if (factor === 1) {
                continue;
            }

            Body.scale(body, factor, factor);
            renderMetadata.scale *= factor;
        }
    }

    return {
        bodies,
        setAmount,
        fit,
        destroy: removeAllObjects,
    };
}
