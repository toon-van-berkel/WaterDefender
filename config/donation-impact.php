<?php

return [
    'bottles_per_euro' => 53,
    'kilograms_per_bottle' => 0.02,
    'objects' => [
        'bottle' => [
            'name' => 'Bottle',
            'bottles' => 1,
            'visual_size' => 30,
            'fact' => 'Plastic bottles are commonly found during shoreline cleanups. Removing them helps prevent them from breaking into smaller plastic fragments.',
        ],
        'bag' => [
            'name' => 'Small bag',
            'bottles' => 10,
            'visual_size' => 39,
            'fact' => 'Floating plastic bags can resemble prey to marine animals. Keeping bags out of waterways reduces the risk of ingestion.',
        ],
        'cardboard-box' => [
            'name' => 'Cardboard box',
            'bottles' => 100,
            'visual_size' => 48,
            'fact' => 'Cardboard absorbs water and breaks apart over time. Boxes with plastic coatings or tape can leave plastic behind.',
        ],
        'wheelie-bin' => [
            'name' => 'Wheelie bin',
            'bottles' => 1000,
            'visual_size' => 60,
            'fact' => 'Loose waste can escape bins during storms and travel through drains into rivers and the sea.',
        ],
        'car' => [
            'name' => 'Car',
            'bottles' => 10000,
            'visual_size' => 78,
            'fact' => 'Tyres shed tiny particles as vehicles drive. Rain can carry these particles through stormwater systems into waterways.',
        ],
        'container' => [
            'name' => 'Container',
            'bottles' => 100000,
            'visual_size' => 94,
            'fact' => 'Lost cargo containers can release large quantities of debris. Preventing losses helps keep that material out of the ocean.',
        ],
        'truck' => [
            'name' => 'Truck',
            'bottles' => 1000000,
            'visual_size' => 112,
            'fact' => 'Large vehicles also shed tyre particles. Road runoff can transport them into rivers and coastal waters.',
        ],
        'warehouse' => [
            'name' => 'Warehouse',
            'bottles' => 10000000,
            'visual_size' => 132,
            'fact' => 'Warehouses often store goods on plastic pallets or in plastic wrapping. Securing packaging helps prevent litter from reaching waterways.',
        ],
        'cargo-ship' => [
            'name' => 'Cargo ship',
            'bottles' => 100000000,
            'visual_size' => 156,
            'fact' => 'Cargo ships carry goods across oceans. Lost containers and unsecured cargo can introduce debris into marine habitats.',
        ],
    ],
];
