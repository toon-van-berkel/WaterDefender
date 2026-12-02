// Search exact combinations without quantity multipliers.
export function findExactGroups(total, sortedTypes, minimumBodyCount, softMaxBodies) {
    // Normalise capacities using the smallest non-bottle denomination.
    const unitValue = sortedTypes.at(-2).bottleCount;

    // The remainder cannot be represented by larger denominations, so keep it as bottles.
    const bottleRemainder = total % unitValue;
    const denominationValues = sortedTypes
        .slice(0, -1)
        .map((type) => type.bottleCount / unitValue);
    const targetValue = Math.floor(total / unitValue);
    const failedSearches = new Set();

    // Try larger denominations first while searching for the smallest body count.
    const firstBodyCount = Math.max(
        minimumBodyCount,
        bottleRemainder + Math.ceil(targetValue / denominationValues[0]),
    );

    for (let bodyCount = firstBodyCount; bodyCount <= softMaxBodies; bodyCount++) {
        const nonBottleBodyCount = bodyCount - bottleRemainder;
        const combination = searchCombination(
            0,
            targetValue,
            nonBottleBodyCount,
            denominationValues,
            failedSearches,
        );

        if (!combination) {
            continue;
        }

        return createExactGroups(combination, bottleRemainder, sortedTypes);
    }

    return null;
}

// Recursively search the remaining denominations for an exact slot allocation.
function searchCombination(
    typeIndex,
    remainingValue,
    remainingSlots,
    denominationValues,
    failedSearches,
) {
    if (remainingSlots === 0) {
        return remainingValue === 0 ? [] : null;
    }

    if (
        typeIndex >= denominationValues.length ||
        remainingValue < remainingSlots ||
        remainingValue > remainingSlots * denominationValues[typeIndex]
    ) {
        return null;
    }

    if (typeIndex === denominationValues.length - 1) {
        return remainingValue === remainingSlots ? [remainingSlots] : null;
    }

    const searchKey = `${typeIndex}:${remainingValue}:${remainingSlots}`;

    // Cache failed states so the same impossible branch is not searched repeatedly.
    if (failedSearches.has(searchKey)) {
        return null;
    }

    const currentValue = denominationValues[typeIndex];
    const nextValue = denominationValues[typeIndex + 1];

    // Leave enough value for the smallest remaining objects.
    const maximumCount = Math.min(
        remainingSlots,
        Math.floor((remainingValue - remainingSlots) / (currentValue - 1)),
    );

    // Use enough current objects so smaller objects can represent the remainder.
    const minimumCount = Math.max(
        0,
        Math.ceil(
            (remainingValue - remainingSlots * nextValue) /
                (currentValue - nextValue),
        ),
    );

    for (let currentCount = maximumCount; currentCount >= minimumCount; currentCount--) {
        const nextRemainingValue = remainingValue - currentCount * currentValue;
        const nextRemainingSlots = remainingSlots - currentCount;

        const solution = searchCombination(
            typeIndex + 1,
            nextRemainingValue,
            nextRemainingSlots,
            denominationValues,
            failedSearches,
        );

        if (solution) {
            return [currentCount, ...solution];
        }
    }

    failedSearches.add(searchKey);

    return null;
}

// Convert denomination counts into individual playground objects.
function createExactGroups(combination, bottleRemainder, sortedTypes) {
    const groups = [];

    combination.forEach((quantity, typeIndex) => {
        for (let instance = 0; instance < quantity; instance++) {
            groups.push({ type: sortedTypes[typeIndex], quantity: 1 });
        }
    });

    const bottleType = sortedTypes.at(-1);

    for (let instance = 0; instance < bottleRemainder; instance++) {
        groups.push({ type: bottleType, quantity: 1 });
    }

    return groups;
}
