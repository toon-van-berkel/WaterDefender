// Build fallback groups with multipliers when no exact combination fits the soft limit.
export function createMultiplierGroups(total, sortedTypes, minimumBodyCount, maxBodies) {
    const quantities = sortedTypes.map(() => 0);

    distributeAmount(total, sortedTypes, quantities);

    // Split larger objects until enough objects are available to populate the scene.
    while (countGroups(quantities) < minimumBodyCount) {
        const splittableIndex = quantities.findIndex(
            (quantity, typeIndex) =>
                quantity > 0 && typeIndex < sortedTypes.length - 1,
        );

        if (splittableIndex < 0) {
            break;
        }

        quantities[splittableIndex]--;
        distributeAmount(
            sortedTypes[splittableIndex].bottleCount,
            sortedTypes,
            quantities,
            splittableIndex + 1,
        );
    }

    const multiplierGroups = sortedTypes.flatMap((type, typeIndex) => {
        if (quantities[typeIndex] === 0) {
            return [];
        }

        return [{ type, quantity: quantities[typeIndex] }];
    });

    // Use the remaining body budget to reduce the size of multiplier groups.
    const availableSingles =
        Math.min(maxBodies, Math.max(minimumBodyCount, countGroups(quantities))) -
        multiplierGroups.length;

    return splitMultiplierGroups(multiplierGroups, availableSingles);
}

// Divide multiplier groups into individual objects until the body budget is reached.
function splitMultiplierGroups(groups, availableSingles) {
    const result = [];
    let remainingSingles = availableSingles;

    for (const { type, quantity } of groups) {
        const singleCount = Math.min(quantity - 1, remainingSingles);
        remainingSingles -= singleCount;

        for (let instance = 0; instance < singleCount; instance++) {
            result.push({ type, quantity: 1 });
        }

        result.push({ type, quantity: quantity - singleCount });
    }

    return result;
}

// Greedily distribute the largest denominations first, preserving the exact amount.
function distributeAmount(amount, sortedTypes, quantities, startIndex = 0) {
    let remainingAmount = amount;

    for (let typeIndex = startIndex; typeIndex < sortedTypes.length; typeIndex++) {
        const bottleCount = sortedTypes[typeIndex].bottleCount;

        quantities[typeIndex] += Math.floor(remainingAmount / bottleCount);
        remainingAmount %= bottleCount;
    }
}

function countGroups(quantities) {
    return quantities.reduce((total, quantity) => total + quantity, 0);
}
