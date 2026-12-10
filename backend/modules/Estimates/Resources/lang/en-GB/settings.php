<?php

return [
    'estimate' => [
        'search_keywords' => 'customize, quotation, quote, number, prefix, digit, next, logo,'.
                             ' name, price, quantity, template, title, subheading, footer,'.
                             ' note, hide, due, colour, approval, terms, column',
        'item'            => 'Items',
        'price'           => 'Price',
        'rate'            => 'Rate',
        'quantity'        => 'Quantity',
        'approval_terms'  => 'Approval Terms',
        'choose_template' => 'Choose quotation template',
        'new_customer'    => 'New Quotation Template (sent to customer)',
        'remind_customer' => 'Quotation Reminder Template (sent to customer)',
        'remind_admin'    => 'Quotation Reminder Template (sent to admin)',
        'view_admin'      => 'Quotation View Template (sent to admin)',
        'approved_admin'  => 'Quotation Approved Template (sent to admin)',
        'refused_admin'   => 'Quotation Refused Template (sent to admin)',


        'form_description' => [
            'general'  => 'Set the defaults for formatting your quotation numbers and payment terms.',
            'template' => 'Select one of the templates below for your quotations.',
            'default'  => 'Selecting defaults for quotations will pre-populate titles, subheadings,'.
                          ' notes, and footers. So you don\'t need to edit quotation each time to '.
                          'look more professional.',
            'column'   => 'Customize how the quotation columns are named. '.
                          'If you like to hide item descriptions and amounts in lines,'.
                          ' you can change it here.',
        ],
    ],

    'prefix'     => 'Number Prefix',
    'digit'      => 'Number Digit',
    'next'       => 'Next Number',
    'title'      => 'Title',
    'subheading' => 'Subheading',
    'notes'      => 'Notes',

    'subject' => 'Subject',
    'body'    => 'Body',
    'tags'    => '<strong>Available Tags:</strong> :tag_list',

    'scheduling' => [
        'send_estimate' => 'Send Quotations Reminder',
        'estimate_days' => 'Send Before Expire Days',
    ],
];
