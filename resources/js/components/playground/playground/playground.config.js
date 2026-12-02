export const PLAYGROUND_CONFIG = {
    objects: {
        fitPadding: 0.85,
        // Spawn positions are fractions of the playground dimensions.
        spawn: {
            xOffset: 0.2,
            xRange: 0.6,
            yOffset: 0.15,
            yRange: 0.5,
        },
    },
    engine: {
        enableSleeping: true,
        positionIterations: 10,
        velocityIterations: 8,
    },
    rendering: {
        background: '#18212b',
        // Limit canvas resolution to reduce rendering overhead on high-DPI screens.
        maxPixelRatio: 1.5,
    },
    boundaries: {
        thickness: 100,
        friction: 0.6,
        restitution: 0.15,
        // Ignore small overlaps to prevent collision jitter.
        tolerance: 2,
    },
    physics: {
        maxSpeed: 24,
        escapeRestitution: 0.25,
    },
    dragging: {
        stiffness: 0.2,
        damping: 0.12,
    },
    throwing: {
        sampleDuration: 100,
        minSampleDuration: 8,
        // Convert pointer movement to Matter.js's nominal 60 Hz timestep.
        stepDuration: 1000 / 60,
    },
};
