// Limit speed while preserving the movement direction.
export function limitVelocity(velocity, maximumSpeed) {
    const speed = Math.hypot(velocity.x, velocity.y);

    if (speed <= maximumSpeed) {
        return velocity;
    }

    const speedMultiplier = maximumSpeed / speed;

    return {
        x: velocity.x * speedMultiplier,
        y: velocity.y * speedMultiplier,
    };
}
