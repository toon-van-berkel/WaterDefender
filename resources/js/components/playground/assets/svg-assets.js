import { getObjectDefinition } from '../objects/objects.registry.js';

const SVG_NAMESPACE = 'http://www.w3.org/2000/svg';
const imageCache = new Map();

// Parse a fresh SVG instance so customisation never changes the source template.
function createSvgAsset(
    template,
    { width, height, attributes = {} } = {},
) {
    const templateElement = document.createElement('template');
    templateElement.innerHTML = template.trim();
    const svg = templateElement.content.firstElementChild;

    svg.setAttribute('xmlns', SVG_NAMESPACE);

    if (width !== undefined) {
        svg.setAttribute('width', width);
    }

    if (height !== undefined) {
        svg.setAttribute('height', height);
    }

    for (const [selector, elementAttributes] of Object.entries(attributes)) {
        const element = svg.querySelector(selector);

        if (!element) {
            throw new RangeError(`SVG selector not found: ${selector}`);
        }

        for (const [name, value] of Object.entries(elementAttributes)) {
            element.setAttribute(name, value);
        }
    }

    return document.importNode(svg, true);
}

// Create an independent SVG instance from a registered object.
export function createAsset(objectId, appearanceOverrides = {}) {
    const definition = getObjectDefinition(objectId);

    if (!definition) {
        throw new RangeError(`Unknown playground object: ${objectId}`);
    }

    const appearance = { ...definition.defaults, ...appearanceOverrides };
    const attributes = {};

    // Convert appearance settings into SVG element attributes.
    for (const [appearanceName, mappings] of Object.entries(
        definition.appearanceAttributes,
    )) {
        for (const [selector, attribute] of mappings) {
            attributes[selector] ??= {};
            attributes[selector][attribute] = appearance[appearanceName];
        }
    }

    return createSvgAsset(definition.template, {
        width: appearanceOverrides.width ?? definition.width,
        height: appearanceOverrides.height ?? definition.height,
        attributes,
    });
}

// Create an image once for each unique asset appearance.
export function getAssetImage(objectId, appearanceOverrides = {}) {
    const cacheKey = JSON.stringify({
        objectId,
        appearance: appearanceOverrides,
    });

    if (!imageCache.has(cacheKey)) {
        const svg = createAsset(objectId, appearanceOverrides);
        const image = createImageFromSvg(svg);

        imageCache.set(cacheKey, image);
    }

    return imageCache.get(cacheKey);
}

// Convert an SVG element to a browser image using a data URL.
function createImageFromSvg(svg) {
    const source = new XMLSerializer().serializeToString(svg);
    const image = new Image();

    image.src = `data:image/svg+xml;charset=utf-8,${encodeURIComponent(source)}`;

    return image;
}
