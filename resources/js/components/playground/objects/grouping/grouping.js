import { findExactGroups } from './grouping.exact.js';
import { createMultiplierGroups } from './grouping.multipliers.js';

// Select the grouping strategy after validating the requested bottle amount.
export function groupObjects(total, types, config) {
    if (!Number.isSafeInteger(total) || total < 0) {
        throw new RangeError('Invalid bottle count');
    }

    const sortedTypes = [...types].sort(
        (firstType, secondType) => secondType.bottleCount - firstType.bottleCount,
    );
    const { maxBodies, minBodies, softMaxBodies } = config;

    validateGroupingConfig(
        maxBodies,
        minBodies,
        softMaxBodies,
        sortedTypes.length,
    );
    validateGroupingTypes(sortedTypes, softMaxBodies);

    const minimumBodyCount = Math.min(total, minBodies);
    const bottleType = sortedTypes.at(-1);

    if (total <= maxBodies) {
        return Array.from({ length: total }, () => ({
            type: bottleType,
            quantity: 1,
        }));
    }

    const exactGroups = findExactGroups(
        total,
        sortedTypes,
        minimumBodyCount,
        softMaxBodies,
    );

    if (exactGroups) {
        return exactGroups;
    }

    return createMultiplierGroups(
        total,
        sortedTypes,
        minimumBodyCount,
        maxBodies,
    );
}

// Validate the denomination assumptions required by the exact grouping search.
function validateGroupingTypes(sortedTypes, softMaxBodies) {
    if (sortedTypes.length < 2) {
        throw new RangeError('At least two object types are required');
    }

    const capacities = sortedTypes.map((type) => type.bottleCount);

    for (const capacity of capacities) {
        if (!Number.isSafeInteger(capacity) || capacity <= 0) {
            throw new RangeError('Object capacities must be positive integers');
        }
    }

    if (new Set(capacities).size !== capacities.length) {
        throw new RangeError('Object capacities must be unique');
    }

    if (capacities.at(-1) !== 1) {
        throw new RangeError('A single-bottle object is required');
    }

    const groupingUnit = capacities.at(-2);

    // Every larger denomination must be divisible by the smallest larger object.
    for (const capacity of capacities.slice(0, -1)) {
        if (capacity % groupingUnit !== 0) {
            throw new RangeError('Incompatible object capacity');
        }
    }

    // The exact search reserves slots for the single-bottle remainder.
    if (softMaxBodies >= groupingUnit) {
        throw new RangeError('The secondary body limit must be below the grouping unit');
    }
}

function validateGroupingConfig(
    maxBodies,
    minBodies,
    softMaxBodies,
    objectTypeCount,
) {
    const limits = [minBodies, maxBodies, softMaxBodies];

    for (const limit of limits) {
        if (!Number.isSafeInteger(limit) || limit <= 0) {
            throw new RangeError('Grouping limits must be positive integers');
        }
    }

    if (minBodies > maxBodies || maxBodies > softMaxBodies) {
        throw new RangeError('Grouping limits must satisfy min <= max <= softMax');
    }

    if (maxBodies < objectTypeCount) {
        throw new RangeError(
            'Maximum body limit cannot be smaller than the number of object types',
        );
    }
}

