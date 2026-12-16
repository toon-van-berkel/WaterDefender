export function findExactGroups(total, sortedTypes) {
    let remaining = total;
    const groups = [];

    for (const type of sortedTypes) {
        const quantity = Math.floor(remaining / type.bottleCount);

        if (quantity > 0) {
            groups.push({ type, quantity });
            remaining %= type.bottleCount;
        }
    }

    return groups;
}
