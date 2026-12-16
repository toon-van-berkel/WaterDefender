import Matter from 'matter-js';

import { DEFAULT_BODY_PHYSICS } from './physics.config.js';

const { Bodies, Vertices } = Matter;

const OUTLINES = {
    bottle: [
        [6, 2],
        [10, 2],
        [14, 12],
        [14, 34],
        [12, 36],
        [4, 36],
        [2, 34],
        [2, 12],
    ],
    bag: [
        [7, 2],
        [25, 2],
        [30, 25],
        [30, 32],
        [25, 38],
        [7, 38],
        [2, 32],
        [2, 25],
    ],
    'cardboard-box': [
        [1, 2],
        [35, 2],
        [35, 30],
        [1, 30],
    ],
    'wheelie-bin': [
        [2, 3],
        [34, 3],
        [31, 40],
        [30, 46],
        [9, 42],
    ],
    container: [
        [1, 2],
        [63, 2],
        [63, 32],
        [1, 32],
    ],
    car: [
        [2, 17],
        [12, 14],
        [22, 3],
        [43, 3],
        [53, 14],
        [62, 18],
        [62, 30],
        [2, 30],
    ],
    truck: [
        [1, 3],
        [52, 3],
        [79, 22],
        [79, 39],
        [1, 39],
    ],
    warehouse: [
        [2, 19],
        [40, 2],
        [78, 19],
        [78, 54],
        [2, 54],
    ],
    'cargo-ship': [
        [1, 29],
        [8, 29],
        [13, 9],
        [20, 9],
        [26, 17],
        [30, 7],
        [93, 7],
        [99, 29],
        [88, 44],
        [15, 44],
    ],
};

export function createPhysicsBody(objectDefinition, { x, y, scale = 1, angle = 0 } = {}) {
    const { width, height, id } = objectDefinition;
    const vertices = Vertices.hull(
        OUTLINES[id].map(([left, top]) => ({
            x: (left - width / 2) * scale,
            y: (top - height / 2) * scale,
        })),
    );
    const centre = Vertices.centre(vertices);
    const body = Bodies.fromVertices(x, y, [vertices], {
        ...DEFAULT_BODY_PHYSICS,
        angle,
        render: { visible: false },
    });

    body.plugin.spriteOffset = { x: -centre.x / scale, y: -centre.y / scale };

    return body;
}
