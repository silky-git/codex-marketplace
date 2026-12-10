<?php

return [
    'document' => [
        \Modules\CreditDebitNotes\Models\CreditNote::TYPE => [
            'alias'               => 'credit-debit-notes',
            'group'               => 'credit-debit-notes',
            'route'               => [
                'prefix'    => 'credit-notes',
                'parameter' => 'credit_note',
            ],
            'permission'          => [
                'prefix' => 'credit-notes',
            ],
            'translation'         => [
                'prefix'             => 'credit_notes',
                'advanced_accordion' => 'credit-debit-notes::general.category',
            ],
            'setting'             => [
                'prefix' => 'credit_note',
            ],
            'category_type'       => 'income',
            'transaction_type'    => 'income',
            'contact_type'        => 'customer',
            'hide'                => [],
            'class'               => [],
            'script'              => [
                'folder' => 'credit_notes',
                'file'   => 'documents',
            ],
            'search_string_model' => 'Modules\CreditDebitNotes\Models\CreditNote',
            'status_workflow'     => [
                'draft'     => 'send',
                'sent'      => 'make-refund',
                'cancelled' => 'restore',
            ],
        ],

        \Modules\CreditDebitNotes\Models\DebitNote::TYPE => [
            'alias'               => 'credit-debit-notes',
            'group'               => 'credit-debit-notes',
            'route'               => [
                'prefix'    => 'debit-notes',
                'parameter' => 'debit_note',
            ],
            'permission'          => [
                'prefix' => 'debit-notes',
            ],
            'translation'         => [
                'prefix'             => 'debit_notes',
                'advanced_accordion' => 'credit-debit-notes::general.category',
            ],
            'setting'             => [
                'prefix' => 'debit_note',
            ],
            'category_type'       => 'expense',
            'transaction_type'    => 'expense',
            'contact_type'        => 'vendor',
            'hide'                => [],
            'class'               => [],
            'script'              => [
                'folder' => 'debit_notes',
                'file'   => 'documents',
            ],
            'search_string_model' => 'Modules\CreditDebitNotes\Models\DebitNote',
        ],

        \Modules\CreditDebitNotes\Models\SalesDebitNote::SALES_DEBIT_NOTE_TYPE => [
            'alias'               => 'credit-debit-notes',
            'group'               => 'credit-debit-notes',
            'route'               => [
                'prefix'    => 'sales-debit-notes',
                'parameter' => 'sales_debit_note',
            ],
            'permission'          => [
                'prefix' => 'credit-notes',
            ],
            'translation'         => [
                'prefix'             => 'sales-debit-notes',
                'advanced_accordion' => 'credit-debit-notes::general.category',
                'page'         => 'credit-debit-notes::general.sales_debit_notes',
            ],
            'setting'             => [
                'prefix' => 'sales_debit_note',
            ],
            'category_type'       => 'income',
            'transaction_type'    => 'income',
            'contact_type'        => 'customer',
            'hide'                => [],
            'class'               => [],
            'script'              => [
                'folder' => 'credit_notes',
                'file'   => 'documents',
            ],
            'search_string_model' => 'Modules\CreditDebitNotes\Models\SalesDebitNote',
            'status_workflow'     => [
                'draft'     => 'send',
                'sent'      => 'make-refund',
                'cancelled' => 'restore',
            ],
        ],
    ],

];
