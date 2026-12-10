<?php

return [

    'name' => 'Bin Location|Bin Locations',
    'fields' => [
        'warehouse_id' => 'Warehouse',
        'shelve_id' => 'Shelve',
        'code' => 'Code',
        'length' => 'Length',
        'width' => 'Width',
        'height' => 'Height',
        'is_active' => 'Is Active',
        'in_cm' => 'Dimensions should be in cm',
    ],
    'api_messages' => [
        'item_assigned_to_bin' => 'Item assigned to bin location !',
        'item_unassigned_to_bin' => 'Item unassigned from bin location !'
    ]
];
