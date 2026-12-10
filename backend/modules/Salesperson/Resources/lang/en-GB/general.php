<?php

return [

    'name' => 'Salesperson',
    'description' => 'Follow the sales made by the salesperson from the reports',

    'default_position' => 'Default Position',

    'reports' => [
        'name' => [
            'invoice_count' => 'Invoice Count',
            'invoice_amount' => 'Invoice Amount',
        ],
        'description' => [
            'invoice_count' => 'Reports the invoice numbers of salesperson',
            'invoice_amount' => 'Reports the invoice amounts of salesperson',
        ],
    ]
];
