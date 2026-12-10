<?php

return [
    'operation' => [
        'pos-order' => 'negative',
    ],

    'document' => [
        \Modules\Pos\Models\Order::TYPE => [
            'alias'               => 'pos',
            'group'               => 'pos',
            'route'               => [
                'prefix'    => 'orders',
                'parameter' => 'order',
                'print'     => 'pos.receipts.print',
                'pdf'       => 'pos.receipts.pdf',
                'create'    => 'pos.pos',
            ],
            'permission'          => [
                'prefix' => 'orders',
            ],
            'translation'         => [
                'prefix'         => 'orders',
                'document_title' => 'pos::general.orders',
            ],
            'category_type'       => 'income',
            'transaction_type'    => 'income',
            'contact_type'        => 'customer',
            'hide'                => [],
            'class'               => [],
            'script'              => [
                'folder' => 'pos',
                'file'   => 'documents',
            ],
            'search_string_model' => 'Modules\Pos\Models\Order',
        ],
    ],
];
