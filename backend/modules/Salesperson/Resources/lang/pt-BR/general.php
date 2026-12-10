<?php

return [

    'name' => 'Vendedor',
    'description' => 'Acompanhe as vendas feitas pelo vendedor a partir dos relatórios',

    'default_position' => 'Posição Padrão',

    'reports' => [
        'name' => [
            'invoice_count' => 'Quantidade de faturas',
            'invoice_amount' => 'Valor da faturas',
        ],
        'description' => [
            'invoice_count' => 'Reporta a quantidade de faturas do vendedor',
            'invoice_amount' => 'Reporta o valor das faturas do vendedor',
        ],
    ]
];
