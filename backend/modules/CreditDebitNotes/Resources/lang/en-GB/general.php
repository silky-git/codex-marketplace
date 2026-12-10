<?php

return [

    'name'        => 'Credit/Debit Notes',
    'description' => 'Create credit or debit notes',

    'credit_notes' => 'Credit Note|Credit Notes',
    'debit_notes'  => 'Debit Note|Debit Notes',
    'sales_debit_notes' => 'Sales Debit Note|Sales Debit Notes',
    'sales_debit_note_to' => 'Sales Debit Note to',

    'vendors' => 'Vendor|Vendors',

    'category' => 'Category',

    'empty' => [
        'credit_notes' => 'Credit notes are typically used when there has been an error in an already-issued invoice, such as an incorrect amount, or damaged goods, or when a customer wishes to change their original order.',
        'debit_notes'  => 'Debit notes are typically issued from a customer to their seller to indicate or request a return of funds due to incorrect or damaged goods received, purchase cancellation, or other specified circumstances.',
        'sales_debit_notes' => 'A debit note is typically used when there is an increase in the amount due on an already-issued invoice, such as additional charges, pricing errors, or penalties. It serves as a formal document to notify the buyer of the adjustment. Check out the ZATCA documentation for more details.',
    ],
    "prevent_delete"    =>  "The credit note cannot be deleted because it is linked to other invoices"
];
