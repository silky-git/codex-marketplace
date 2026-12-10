<?php

return [
    'title'                    => 'Email Templates',
    'statement_remind_vendor' => [
        'subject' => 'Aviso de Declaração',
        'body'    => 'Caro(a) {vendor_name},' .
                     '<br /><br />' .
                     'Este é um aviso para o sua <strong>declaração</strong>.' .
                     '<br /><br />' .
                     'O balanço final da declaração de {from_date} até {to_date} é: {statement_closing_balance}.'
                     .
                     '<br /><br />' .
                     'Cumprimentos,' .
                     '<br />' .
                     '{company_name}',
    ],
];
