export function denseSceneBudget(width, height, objectCount) {
    const area = width * height;
    let budget = 24;

    if (area < 100000) {
        budget = 8;
    } else if (area < 170000) {
        budget = 12;
    } else if (area < 260000) {
        budget = 16;
    }

    return Math.max(budget, objectCount);
}
