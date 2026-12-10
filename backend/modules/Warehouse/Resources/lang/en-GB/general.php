<?php

return [

    'name' => 'Warehouse|Warehouses',
    'warehouses' => 'Warehouses',
    'zones' => 'Zone|Zones',
    'racks' => 'Racks|Racks',
    'shelves' => 'Shelve|Shelves',
    'bin_locations' => 'Bin Location|Bin Locations',
    'print_barcode' => 'Print Barcode',
    'items' => 'Item|Items',

    'empty' => [
        'zones' => 'Zones used for divide the warehouse.
                        You can add multiple Zones.
                        Zones also can be divided into shelves',
       'racks' => 'Racks used for divide the Zones.
                        You can add multiple Racks.',
        'shelves' => 'Shelves used for divide the Zones.
                        You can add multiple Shelves.',
        'bin_locations' => 'Bin location is the smallest unit of space inside a warehouse where merchants store their goods.
                            Bin locations simplify the inventory management processes, ensuring merchants always know where to store and find their products.',
    ],
];
