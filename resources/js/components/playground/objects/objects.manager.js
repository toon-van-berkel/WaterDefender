import Matter from 'matter-js';
import { createPlaygroundObject } from './objects.factory.js';
import {
    OBJECT_GROUPING_CONFIG,
    OBJECT_REGISTRY,
} from './objects.registry.js';
import { groupObjects } from './grouping/grouping.js';
import { PLAYGROUND_CONFIG } from '../playground/playground.config.js';

const { Body, Composite } = Matter;

export function createObjectManager(playgroundState, beforeRemove = () => {}) {
    const { engine } = playgroundState;
    const { objects: objectConfig } = PLAYGROUND_CONFIG;
    const bodies = [];

    function calculateObjectScale(objectDefinition) {
        const availableSize = Math.min(
            playgroundState.width,
            playgroundState.height,
        );
        const objectDiagonal = Math.hypot(
            objectDefinition.width,
            objectDefinition.height,
        );

        // Use the diagonal so rotated objects also fit inside the container.
        return Math.min(
            objectDefinition.initialScale,
            (availableSize / objectDiagonal) * objectConfig.fitPadding,
        );
    }

    // Spawn an object at a random position inside the configured spawn area.
    function spawnObject(objectDefinition, quantity = 1) {
        const { spawn } = objectConfig;

        const xPosition = spawn.xOffset + Math.random() * spawn.xRange;
        const yPosition = spawn.yOffset + Math.random() * spawn.yRange;
        const x = playgroundState.width * xPosition;
        const y = playgroundState.height * yPosition;
        const scale = calculateObjectScale(objectDefinition);
        const angle = (Math.random() - 0.5) * Math.PI;

        const body = createPlaygroundObject(objectDefinition, {
            x,
            y,
            scale,
            angle,
            quantity,
        });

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

        const groups = groupObjects(
            amount,
            OBJECT_REGISTRY,
            OBJECT_GROUPING_CONFIG,
        );

        removeAllObjects();

        for (const { type, quantity } of groups) {
            spawnObject(type, quantity);
        }

        return true;
    }

    function fit() {
        for (const body of bodies) {
            const renderMetadata = body.plugin.render;
            const objectDefinition = body.plugin.object.definition;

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
