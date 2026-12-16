import { findExactGroups } from './grouping.exact.js';
import { limitGroupBodies } from './grouping.multipliers.js';

export function groupObjects(total, types, maxBodies) {
    if (!Number.isSafeInteger(total) || total < 0 || !Number.isSafeInteger(maxBodies) || maxBodies < types.length) {
        throw new RangeError('Invalid playground amount or body limit');
    }

    const sortedTypes = [...types].sort((first, second) => second.bottleCount - first.bottleCount);

    if (
        !sortedTypes.length ||
        total % sortedTypes.at(-1).bottleCount !== 0 ||
        sortedTypes.some(
            (type, index) =>
                !Number.isSafeInteger(type.bottleCount) ||
                type.bottleCount < 1 ||
                !Number.isInteger(Math.log10(type.bottleCount)) ||
                (index > 0 && sortedTypes[index - 1].bottleCount <= type.bottleCount),
        )
    ) {
        throw new RangeError('Playground denominations must be distinct powers of ten that represent the total');
    }

    return limitGroupBodies(findExactGroups(total, sortedTypes), maxBodies);
}
