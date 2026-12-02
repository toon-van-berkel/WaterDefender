import Matter from 'matter-js';

import { DEFAULT_BODY_PHYSICS } from './physics.config.js';

const { Bodies, Body } = Matter;
const HIDDEN = { render: { visible: false } };

// Create the bottle's compound collision shape; the cached SVG is drawn separately.
export function createBottlePhysicsBody({ x = 0, y = 0, scale = 1, angle = 0, physics = {} } = {}) {
    const bottle = Body.create({
        ...DEFAULT_BODY_PHYSICS,
        ...physics,
        ...HIDDEN,
        parts: [
            // Cap.
            Bodies.rectangle(0, -15.5, 6, 3, HIDDEN),

            // Neck.
            Bodies.rectangle(0, -13, 4, 4, HIDDEN),

            // Shoulders.
            Bodies.trapezoid(0, -9, 12, 4, 2 / 3, HIDDEN),

            // Body with rounded corners.
            Bodies.rectangle(0, 5, 12, 24, { ...HIDDEN, chamfer: { radius: 2 } }),
        ],
    });

    Body.scale(bottle, scale, scale);
    Body.setPosition(bottle, { x, y });
    Body.setAngle(bottle, angle);

    return bottle;
}
