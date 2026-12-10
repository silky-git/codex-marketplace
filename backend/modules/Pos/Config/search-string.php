<?php

return [

    Modules\Pos\Models\Order::class => [
        'columns' => [
            'id',
            'document_number' => ['searchable' => true],
            'status',
            'issued_at'       => ['date' => true],
            'amount',
            'currency_code'   => [
                'route' => 'currencies.index'
            ],
            'contact_id'      => [
                'key'   => 'customer',
                'route' => 'customers.index'
            ],
            'contact_name'    => ['searchable' => true],
            'contact_email'   => ['searchable' => true],
            'contact_tax_number',
            'contact_phone'   => ['searchable' => true],
            'contact_address' => ['searchable' => true],
            'category_id'     => [
                'route' => 'categories.index'
            ],
            'transactions' => [
                'key' => 'payment_method',
                'route' => 'payments.index'
            ],
        ],
    ],
    Modules\Pos\Models\CashRegister::class => [
        'columns' => [
            'id',
            'status' => [
                'values' => [
                    'open' => 'pos::cash-register.open_shift',
                    'close' => 'pos::cash-register.close_shift_title',
                ],
            ],
            'closed_at' => ['date' => true],
            'created_at' => ['date' => true],
            'warehouse_id' => [
                'route' => 'inventory.warehouses.index'
            ],
            'user_id' => [
                'route' => 'pos.users.index'
            ],
        ],
    ]

];
