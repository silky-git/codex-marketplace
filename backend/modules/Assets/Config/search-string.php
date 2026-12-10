<?php

return [

    Modules\Assets\Models\Asset::class => [
        'columns' => [
            'id',
            'name'        => ['searchable' => true],
            'description' => ['searchable' => true],
            'category_id' => [
                'route' => 'categories.index'
            ],
            'latest_allotment' => [
                'relationship' => true,
                'key'          => 'employee',
                'route'        => 'assets.employees.index'
            ],
        ],
    ],

];
