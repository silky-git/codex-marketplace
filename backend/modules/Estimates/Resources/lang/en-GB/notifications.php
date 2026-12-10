<?php
return [
    'menu' => [
        'estimate_new_customer' => [
            'title'       => 'New Quotation',
            'description' => '<strong>:estimate_number</strong> Quotation is created. ' .
                             'You can <a href=":estimate_portal_link">click here</a> to see the details.',
        ],
        'estimate_remind_customer' => [
            'title'       => 'Quotation Reminder',
            'description' => '<strong>:estimate_number</strong> euotation will be expired at <strong>:estimate_expiry_date</strong>. ' .
                             'You can <a href=":estimate_portal_link">click here</a> to see the details.',
        ],
        'estimate_remind_admin' => [
            'title'       => 'Quotation Reminder',
            'description' => '<strong>:estimate_number</strong> quotation will be expired at <strong>:estimate_expiry_date</strong>. ' .
                             'You can <a href=":estimate_admin_link">click here</a> to see the details.',
        ],
        'estimate_view_admin' => [
            'title'       => 'Quotation Viewed',
            'description' => '<strong>:customer_name</strong> has viewed the <strong>:estimate_number</strong> quotation. ' .
                             'You can <a href=":estimate_admin_link">click here</a> to see the details.',
        ],
        'estimate_approved_admin' => [
            'title'       => 'Quotation Approved',
            'description' => ':customer_name approved <strong>:estimate_number</strong> quotation. ' .
                             'You can <a href=":estimate_admin_link">click here</a> to see the details.',
        ],
        'estimate_refused_admin' => [
            'title'       => 'Quotation Refused',
            'description' => ':customer_name refused <strong>:estimate_number</strong> quotation. ' .
                             'You can <a href=":estimate_admin_link">click here</a> to see the details.',
        ],
    ],
];
