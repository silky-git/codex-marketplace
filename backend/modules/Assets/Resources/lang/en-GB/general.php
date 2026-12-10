<?php

return [

    'name'        => 'Assets',
    'description' => 'Track assets given to employees with Assets app',

    'assets'     => 'Asset|Assets',
    'allotments' => 'Allotment|Allotments',

    'asset' => [
        'categories' => [
            'device'   => 'Device',
            'vehicle'  => 'Vehicle',
            'computer' => 'Computer',
        ],
    ],

    'no_records' => [
        'employee' => 'You dont have any assets to allocate to your employee. When you create an asset, you can allot the assets for employee here.',
        'history' => 'This asset has not been allotted by any employee yet. When you allot this asset, you can keep track the history of the assets here.'
    ],

    'empty' => [
        'assets' => 'Assets are the tools and types of equipment that are assigned to your team to get work done. This app helps you to track your business assets allocations.',
    ],

    "pricing_details" => "Pricing Details",
    "asset_details" => "Asset Details",
    "Market_Place"          =>  'Market Place'
];
