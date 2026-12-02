import Matter from 'matter-js';

import { createBottlePhysicsBody } from './bottle.physics.js';
import { DEFAULT_BODY_PHYSICS } from './physics.config.js';

const { Bodies } = Matter;

// Create a Matter body without loading or generating visual asset data.
export function createPhysicsBody(
    objectDefinition,
    { x, y, scale = 1, angle = 0, physics = {} } = {},
) {
    if (objectDefinition.physics?.strategy === 'bottle') {
        return createBottlePhysicsBody({ x, y, scale, angle, physics });
    }

    // Round the corners without exceeding the body's dimensions.
    const cornerRadius = Math.min(
        2 * scale,
        objectDefinition.height * scale / 4,
    );

    return Bodies.rectangle(
        x,
        y,
        objectDefinition.width * scale,
        objectDefinition.height * scale,
        {
            ...DEFAULT_BODY_PHYSICS,
            ...physics,
            angle,
            chamfer: {
                radius: cornerRadius,
            },
            render: { visible: false },
        },
    );
}
