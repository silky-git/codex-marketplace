<?php

return [

    Modules\Expenses\Models\ExpenseClaim::class => [
        'columns' => [
            'id',
            'document_number'     => ['searchable' => true],
            'status' => [
                'values' => [
                    'draft' => 'documents.statuses.draft',
                    'pending' => 'documents.statuses.pending',
                    'approved' => 'documents.statuses.approved',
                    'partial' => 'documents.statuses.partial',
                    'paid' => 'documents.statuses.paid',
                    'cancelled' => 'documents.statuses.cancelled',
                ],
            ],
            'issued_at'           => ['date' => true],
            'amount',
            'currency_code'       => [
                'route' => 'currencies.index'
            ],
            'contact_id'          => [
                'key'   => 'vendor',
                'route' => 'vendors.index'
            ],
            'details' => [
                'relationship' => true,
                'key'          => 'employee',
                'route'        => 'expenses.employees.index'
            ],
            'contact_name'        => ['searchable' => true],
            'contact_email'       => ['searchable' => true],
            'contact_tax_number',
            'contact_phone'       => ['searchable' => true],
            'contact_address'     => ['searchable' => true],
            'category_id'         => [
                'route' => 'categories.index'
            ],
        ],
    ],

];
