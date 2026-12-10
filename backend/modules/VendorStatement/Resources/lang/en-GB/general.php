<?php

return [

    'name'              => 'Vendor Statement',
    'description'       => 'This is my awesome module',
    'statement'         => 'Statement',
    'vendors_statement'              => ':name\'s Statement',
    'send_email'         => 'Send Email',
    'from'              => 'From Date',
    'until'             => 'Until Date',
    'statementDates'    => 'Statement Dates',

    'template' => [
        'statementOf'   => 'Statement of Account',
        'to'            => 'To',
        'todate'        => 'to',
        'accountSummary'=> 'Account Summary',
        'openingBalance'=> 'Opening Balance',
        'invoiceAmount' => 'Invoice Amount',
        'amountPaid'    => 'Amount Paid',
        'closingBalance'=> 'Closing Balance',
        'document'      => 'Document',
        'value'         => 'Value',
        'paid'          => 'Paid',
        'balance'       => 'Balance',
        'total'         => 'Total',

    ],

    'error' => [
        'dates'      => 'Error: Wrong Dates! "Until Date" must be higher than the "From Date"!',
    ],

];
