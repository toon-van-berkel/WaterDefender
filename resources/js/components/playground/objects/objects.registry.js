import bagTemplate from '../assets/svg/bag.svg?raw';
import bottleTemplate from '../assets/svg/bottle.svg?raw';
import cardboardBoxTemplate from '../assets/svg/cardboard-box.svg?raw';
import cargoShipTemplate from '../assets/svg/cargo-ship.svg?raw';
import carTemplate from '../assets/svg/car.svg?raw';
import containerTemplate from '../assets/svg/container.svg?raw';
import truckTemplate from '../assets/svg/truck.svg?raw';
import warehouseTemplate from '../assets/svg/warehouse.svg?raw';
import wheelieBinTemplate from '../assets/svg/wheelie-bin.svg?raw';

const DEFAULT_INITIAL_SCALE = 1.25;

const DEFAULT_APPEARANCE_MAPPINGS = {
    bodyColor: [['[data-body]', 'fill']],
};

export const OBJECT_REGISTRY = [
    {
        id: 'bottle',
        name: 'Bottle',
        bottleCount: 1,
        template: bottleTemplate,
        width: 16,
        height: 38,
        defaults: {
            labelColor: '#42a5dc',
            capColor: '#42a5dc',
            plasticColor: '#9bcce4',
            outlineColor: '#b5d7e8',
        },
        appearanceAttributes: {
            plasticColor: [['[data-body]', 'fill']],
            outlineColor: [['[data-body]', 'stroke']],
            capColor: [['[data-cap]', 'fill']],
            labelColor: [['[data-label]', 'fill']],
        },
        colorVariants: ['#42a5dc', '#65bd86', '#e5a84e', '#b28bea', '#e27c80'],
        physics: {
            strategy: 'bottle',
        },
    },
    {
        id: 'cardboard-box',
        name: 'Cardboard box',
        bottleCount: 250,
        template: cardboardBoxTemplate,
        width: 36,
        height: 32,
        defaults: {
            bodyColor: '#c69a68',
            tapeColor: '#a57c50',
            outlineColor: '#a57c50',
        },
        appearanceAttributes: {
            ...DEFAULT_APPEARANCE_MAPPINGS,
            tapeColor: [['[data-tape]', 'fill']],
            outlineColor: [
                ['[data-body]', 'stroke'],
                ['[data-seam]', 'stroke'],
            ],
        },
    },
    {
        id: 'bag',
        name: 'Bag',
        bottleCount: 500,
        template: bagTemplate,
        width: 32,
        height: 40,
        defaults: {
            bodyColor: '#7b9199',
            tieColor: '#576e78',
            outlineColor: '#576e78',
        },
        appearanceAttributes: {
            ...DEFAULT_APPEARANCE_MAPPINGS,
            tieColor: [['[data-tie]', 'fill']],
            outlineColor: [['[data-body]', 'stroke']],
        },
    },
    {
        id: 'wheelie-bin',
        name: 'Wheelie bin',
        bottleCount: 2500,
        template: wheelieBinTemplate,
        width: 36,
        height: 48,
        defaults: {
            bodyColor: '#65a77b',
            lidColor: '#43825a',
            wheelColor: '#39454b',
            outlineColor: '#43825a',
        },
        appearanceAttributes: {
            ...DEFAULT_APPEARANCE_MAPPINGS,
            lidColor: [['[data-lid]', 'fill']],
            wheelColor: [['[data-wheel]', 'fill']],
            outlineColor: [
                ['[data-body]', 'stroke'],
                ['[data-ribs]', 'stroke'],
            ],
        },
    },
    {
        id: 'container',
        name: 'Container',
        bottleCount: 10000,
        template: containerTemplate,
        width: 64,
        height: 34,
        defaults: {
            bodyColor: '#5a91b3',
            outlineColor: '#3b6b88',
        },
        appearanceAttributes: {
            ...DEFAULT_APPEARANCE_MAPPINGS,
            outlineColor: [
                ['[data-body]', 'stroke'],
                ['[data-ribs]', 'stroke'],
            ],
        },
    },
    {
        id: 'car',
        name: 'Car',
        bottleCount: 30000,
        template: carTemplate,
        width: 64,
        height: 32,
        defaults: {
            bodyColor: '#42a5dc',
            windowColor: '#c9e6f4',
            wheelColor: '#39454b',
            outlineColor: '#327fad',
        },
        appearanceAttributes: {
            ...DEFAULT_APPEARANCE_MAPPINGS,
            windowColor: [['[data-windows]', 'fill']],
            wheelColor: [['[data-wheels]', 'fill']],
            outlineColor: [['[data-body]', 'stroke']],
        },
    },
    {
        id: 'truck',
        name: 'Truck',
        bottleCount: 1000000,
        template: truckTemplate,
        width: 80,
        height: 42,
        defaults: {
            cargoColor: '#5a91b3',
            cabColor: '#65a77b',
            windowColor: '#c9e6f4',
            wheelColor: '#39454b',
        },
        appearanceAttributes: {
            cargoColor: [['[data-cargo]', 'fill']],
            cabColor: [['[data-cab]', 'fill']],
            windowColor: [['[data-window]', 'fill']],
            wheelColor: [['[data-wheels]', 'fill']],
        },
    },
    {
        id: 'cargo-ship',
        name: 'Cargo ship',
        bottleCount: 10000000,
        template: cargoShipTemplate,
        width: 100,
        height: 48,
        defaults: {
            hullColor: '#3b6b88',
            bridgeColor: '#a5becb',
            cargoColor: '#65a77b',
            secondaryCargoColor: '#5a91b3',
        },
        appearanceAttributes: {
            hullColor: [['[data-hull]', 'fill']],
            bridgeColor: [['[data-bridge]', 'fill']],
            cargoColor: [['[data-cargo]', 'fill']],
            secondaryCargoColor: [['[data-upper-cargo]', 'fill']],
        },
    },
    {
        id: 'warehouse',
        name: 'Warehouse',
        bottleCount: 100000000,
        template: warehouseTemplate,
        width: 80,
        height: 56,
        defaults: {
            bodyColor: '#a5becb',
            doorColor: '#5a91b3',
            outlineColor: '#7b9199',
            detailColor: '#3b6b88',
        },
        appearanceAttributes: {
            ...DEFAULT_APPEARANCE_MAPPINGS,
            doorColor: [['[data-door]', 'fill']],
            outlineColor: [['[data-body]', 'stroke']],
            detailColor: [['[data-ribs]', 'stroke']],
        },
    },
].map((definition) => ({
    initialScale: DEFAULT_INITIAL_SCALE,
    ...definition,
}));

export const OBJECT_GROUPING_CONFIG = {
    maxBodies: 100,
    minBodies: 50,
    softMaxBodies: 125,
};

export function getObjectDefinition(objectId) {
    return OBJECT_REGISTRY.find((object) => object.id === objectId);
}
