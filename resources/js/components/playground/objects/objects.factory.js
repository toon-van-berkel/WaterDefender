import { getAssetImage } from '../assets/svg-assets.js';
import { createPhysicsBody } from '../physics/physics.bodies.js';

// Select a random colour when the object supports colour variations.
function selectAppearance(objectDefinition, overrides) {
    const appearance = { ...objectDefinition.defaults, ...overrides };
    const { colorVariants } = objectDefinition;

    if (!colorVariants?.length) {
        return appearance;
    }

    if (overrides.labelColor == null) {
        const randomIndex = Math.floor(Math.random() * colorVariants.length);

        appearance.labelColor = colorVariants[randomIndex];
    }

    appearance.capColor = overrides.capColor ?? appearance.labelColor;

    return appearance;
}

function createRenderMetadata(objectDefinition, scale, appearance) {
    const image = getAssetImage(objectDefinition.id, appearance);

    return {
        image,
        width: objectDefinition.width,
        height: objectDefinition.height,
        scale,
        offset: null,
    };
}

// Combine a physics body and visual asset into a playground object.
export function createPlaygroundObject(
    objectDefinition,
    { x, y, scale = 1, angle = 0, quantity = 1, appearance = {} },
) {
    const body = createPhysicsBody(objectDefinition, { x, y, scale, angle });
    const selectedAppearance = selectAppearance(objectDefinition, appearance);

    body.plugin.object = {
        definition: objectDefinition,
        quantity,
    };

    body.plugin.render = createRenderMetadata(objectDefinition, scale, selectedAppearance);
    body.plugin.render.offset = body.plugin.spriteOffset;

    return body;
}
