<?php

return [
    // Documents
    'document' => [
        \Modules\Expenses\Models\ExpenseClaim::TYPE => [
            'alias'            => 'expenses',
            'group'            => 'expenses',
            'route'            => [
                'prefix'    => 'expense-claims',
                'parameter' => 'expense_claim',
            ],
            'permission'       => [
                'prefix' => 'expense-claims',
                'create' => 'create-expenses-expense-claims',
            ],
            'translation'      => [
                'prefix'             => 'expense_claims',
                'advanced_accordion' => 'expenses::expense_claims.category_and_attachments'
            ],
            'category_type'    => 'expense',
            'transaction_type' => 'expense',
            'contact_type'     => 'vendor',
            'hide'             => [],
            'class'            => [],
        ],
        'permission'       => [
            'prefix' => 'expense-claims',
        ],
        'translation'      => [
            'prefix'             => 'expense_claims',
            'advanced_accordion' => 'expenses::expense_claims.category_and_attachments'
        ],
        'category_type'    => 'expense',
        'transaction_type' => 'expense',
        'contact_type'     => 'vendor',
        'hide'             => [],
        'class'            => [],
    ],
];
