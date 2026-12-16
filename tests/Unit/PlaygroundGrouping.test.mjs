import assert from 'node:assert/strict';
import test from 'node:test';
import { groupObjects } from '../../resources/js/components/playground/objects/grouping/grouping.js';
import { createPhysicsBody } from '../../resources/js/components/playground/physics/physics.bodies.js';
import { denseSceneBudget } from '../../resources/js/components/playground/core/playground.budget.js';

const types = [1, 10, 100, 1000, 10000, 100000, 1000000, 10000000, 100000000].map((bottleCount) => ({ bottleCount }));
const totalOf = (groups) => groups.reduce((total, { type, quantity }) => total + type.bottleCount * quantity, 0);

test('preserves all nine denominations and the total in a compact playground', () => {
    const budget = denseSceneBudget(300, 250, types.length);
    const groups = groupObjects(999999999, types, budget);

    assert.equal(budget, 9);
    assert.equal(groups.length, 9);
    assert.equal(new Set(groups.map(({ type }) => type)).size, 9);
    assert.equal(totalOf(groups), 999999999);
});

test('updates the body budget across responsive thresholds', () => {
    assert.equal(denseSceneBudget(400, 250, types.length), 12);
    assert.equal(denseSceneBudget(680, 250, types.length), 16);
    assert.equal(denseSceneBudget(1040, 250, types.length), 24);
    assert.equal(denseSceneBudget(300, 250, types.length), 9);
});

test('decomposes the requested example into decimal denominations', () => {
    const groups = groupObjects(7155, types, 80);
    const quantities = Object.fromEntries(
        groups.reduce((counts, { type, quantity }) => {
            counts.set(type.bottleCount, (counts.get(type.bottleCount) ?? 0) + quantity);
            return counts;
        }, new Map()),
    );

    assert.deepEqual(quantities, { 1: 5, 10: 5, 100: 1, 1000: 7 });
    assert.equal(groups.length, 18);
    assert.equal(totalOf(groups), 7155);
});

test('preserves exact totals within the body budget', () => {
    for (const total of [0, 1, 9, 10, 99, 100, 999, 1000000, 9876543210, Number.MAX_SAFE_INTEGER]) {
        const groups = groupObjects(total, types, 80);
        assert.equal(totalOf(groups), total);
        assert.ok(groups.length <= 80);
        assert.ok(groups.every(({ quantity }) => Number.isSafeInteger(quantity) && quantity > 0));
    }
});

test('rejects invalid totals and denominations', () => {
    for (const total of [-1, 1.5, Infinity, Number.MAX_SAFE_INTEGER + 1]) {
        assert.throws(() => groupObjects(total, types, 80), RangeError);
    }

    assert.throws(() => groupObjects(10, [{ bottleCount: 1 }, { bottleCount: 12 }], 80), RangeError);
});

test('preserves the composition when only represented denominations are supplied', () => {
    for (const total of [1, 10, 1000, 7155, 1111111, 9876543210]) {
        const complete = groupObjects(total, types, 80);
        const discovered = [...new Set(complete.map(({ type }) => type))];
        const filtered = groupObjects(total, discovered, 80);
        assert.deepEqual(filtered, complete);
        assert.equal(totalOf(filtered), total);
    }
});

test('rotated physics outlines align with the rendered sprite coordinates', () => {
    const definition = { id: 'bottle', width: 16, height: 38 };
    const scale = 1.5;
    const angle = 0.3;
    const body = createPhysicsBody(definition, { x: 100, y: 100, scale, angle });
    const offset = body.plugin.spriteOffset;
    const localX = (6 - definition.width / 2 + offset.x) * scale;
    const localY = (2 - definition.height / 2 + offset.y) * scale;
    const expected = {
        x: body.position.x + localX * Math.cos(angle) - localY * Math.sin(angle),
        y: body.position.y + localX * Math.sin(angle) + localY * Math.cos(angle),
    };

    assert.ok(body.vertices.some((vertex) => Math.hypot(vertex.x - expected.x, vertex.y - expected.y) < 0.0001));
});

test('all collision hulls stay inside their rotated sprite bounds', () => {
    const sprites = [
        ['bottle', 16, 38],
        ['bag', 32, 40],
        ['cardboard-box', 36, 32],
        ['wheelie-bin', 36, 48],
        ['container', 64, 34],
        ['car', 64, 32],
        ['truck', 80, 42],
        ['warehouse', 80, 56],
        ['cargo-ship', 100, 48],
    ];

    for (const [id, width, height] of sprites) {
        const scale = 1.25;
        const angle = 0.4;
        const body = createPhysicsBody({ id, width, height }, { x: 100, y: 100, scale, angle });
        const offset = body.plugin.spriteOffset;

        for (const vertex of body.vertices) {
            const dx = vertex.x - body.position.x;
            const dy = vertex.y - body.position.y;
            const x = (dx * Math.cos(angle) + dy * Math.sin(angle)) / scale - offset.x + width / 2;
            const y = (-dx * Math.sin(angle) + dy * Math.cos(angle)) / scale - offset.y + height / 2;

            assert.ok(x >= -0.0001 && x <= width + 0.0001, `${id} x=${x}`);
            assert.ok(y >= -0.0001 && y <= height + 0.0001, `${id} y=${y}`);
        }
    }
});
