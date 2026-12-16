export function limitGroupBodies(groups, maxBodies) {
    const totalBodies = groups.reduce((total, group) => total + group.quantity, 0);

    if (totalBodies <= maxBodies) {
        return groups.flatMap(({ type, quantity }) => Array.from({ length: quantity }, () => ({ type, quantity: 1 })));
    }

    const allocations = groups.map((group) => ({ ...group, bodies: 1 }));
    let available = maxBodies - allocations.length;

    while (available > 0) {
        const largest = allocations.reduce((best, group) =>
            group.quantity / group.bodies > best.quantity / best.bodies ? group : best,
        );

        if (largest.bodies >= largest.quantity) {
            break;
        }

        largest.bodies++;
        available--;
    }

    return allocations.flatMap(({ type, quantity, bodies }) => {
        const base = Math.floor(quantity / bodies);
        const remainder = quantity % bodies;

        return Array.from({ length: bodies }, (_, index) => ({
            type,
            quantity: base + (index < remainder ? 1 : 0),
        }));
    });
}
