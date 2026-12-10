<?php

use Modules\CostCenters\Models\CostCenter;

// dd(CostCenter::get());

return [
    CostCenter::class => [
        'columns' => [
            'name' => ['searchable' => true],
            // 'code' => ['searchable' => true],
            'enabled' => ['boolean' => true],
        ],
        "columns" => [
            'name' => ['searchable' => true],
            'enabled' => ['boolean' => true],
            "name" => [
                "route" => "cost-centers.search",
            ],
        ]
    ],
];
