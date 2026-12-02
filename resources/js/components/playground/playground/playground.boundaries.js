import Matter from 'matter-js';
import { PLAYGROUND_CONFIG as config } from './playground.config.js';
import { limitVelocity } from '../physics/physics.velocity.js';

const { Bodies, Body, Composite, Events, Sleeping } = Matter;

export function createBoundaries(playground, bodies) {
    const { engine } = playground;
    let walls = [];

    function build() {
        const { width, height } = playground;
        const { thickness, friction, restitution } = config.boundaries;
        const wallOptions = {
            isStatic: true,
            render: { visible: false },
            friction,
            restitution,
        };

        Composite.remove(engine.world, walls);
        walls = [
            Bodies.rectangle(
                width / 2,
                -thickness / 2,
                width + 2 * thickness,
                thickness,
                wallOptions,
            ),
            Bodies.rectangle(
                width / 2,
                height + thickness / 2,
                width + 2 * thickness,
                thickness,
                wallOptions,
            ),
            Bodies.rectangle(
                -thickness / 2,
                height / 2,
                thickness,
                height + 2 * thickness,
                wallOptions,
            ),
            Bodies.rectangle(
                width + thickness / 2,
                height / 2,
                thickness,
                height + 2 * thickness,
                wallOptions,
            ),
        ];
        Composite.add(engine.world, walls);
    }

    // Correct objects that escape the enclosure during fast movement or resizing.
    function contain(body) {
        const { width, height } = playground;
        const { tolerance } = config.boundaries;
        const { min, max } = body.bounds;
        const horizontalCorrection = calculateBoundaryCorrection(
            min.x,
            max.x,
            width,
            tolerance,
        );
        const verticalCorrection = calculateBoundaryCorrection(
            min.y,
            max.y,
            height,
            tolerance,
        );

        if (!horizontalCorrection && !verticalCorrection) {
            return;
        }

        Sleeping.set(body, false);

        Body.setPosition(body, {
            x: body.position.x + horizontalCorrection,
            y: body.position.y + verticalCorrection,
        });

        const { x, y } = body.velocity;
        const bounce = config.physics.escapeRestitution;

        // Reverse velocity only when the object is moving outside the boundary.
        Body.setVelocity(body, {
            x: horizontalCorrection && x * horizontalCorrection < 0 ? -x * bounce : x,
            y: verticalCorrection && y * verticalCorrection < 0 ? -y * bounce : y,
        });
    }

    function calculateBoundaryCorrection(minimum, maximum, boundarySize, tolerance) {
        if (minimum < -tolerance) {
            return -minimum;
        }

        if (maximum > boundarySize + tolerance) {
            return boundarySize - maximum;
        }

        return 0;
    }

    // Limit movement and contain active bodies after each physics update.
    function containBodies() {
        for (const body of bodies) {
            if (body.isSleeping || body.isStatic) {
                continue;
            }

            const velocity = body.velocity;
            const limitedVelocity = limitVelocity(
                velocity,
                config.physics.maxSpeed,
            );

            // Only update velocity when the speed limit was exceeded.
            if (limitedVelocity !== velocity) {
                Body.setVelocity(body, limitedVelocity);
            }

            contain(body);
        }
    }

    Events.on(engine, 'afterUpdate', containBodies);

    return {
        build,
        contain,
        destroy() {
            Events.off(engine, 'afterUpdate', containBodies);
            Composite.remove(engine.world, walls);
            walls = [];
        },
    };
}
