<?php

return [

    'name'              => 'Extrato do Consumidor',
    'description'       => 'This is my awesome module',
    'statement'         => 'Extrato',
    'send_email'         => 'Enviar Email',
    'from'              => 'Data inicial',
    'until'             => 'Até a data',
    'statementDates'    => 'Datas do Extrato',

    'template' => [
        'statementOf'   => 'Extrato da Conta',
        'to'            => 'Para',
        'todate'        => 'Até',
        'accountSummary'=> 'Resumo da conta',
        'openingBalance'=> 'Saldo inicial',
        'invoiceAmount' => 'Valor das faturas',
        'amountPaid'    => 'Valor pago',
        'closingBalance'=> 'Saldo final',
        'document'      => 'Documento',
        'value'         => 'Valor',
        'paid'          => 'Pago',
        'balance'       => 'Saldo',
        'total'         => 'Total',

    ],

    'error' => [
        'dates'      => 'Erro: Datas erradas! "Até a data" deve ser superior a "Data inicial"!',
    ],

];
