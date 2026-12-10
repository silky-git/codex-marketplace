<?php

return [
    'issued_at'       => 'Expense Claim Date',
    'document_number' => 'Expense Claim Number',
    'expense_date'    => 'Expense Date',
    'contact_info'    => 'Expense Claim From',
    'approver'        => 'Approver',

    'claim_number' => 'Claim Number',

    'timeline_get_paid_title' => 'Make Payment',

    'paid_by_employee_to_reimburse' => 'Paid By Employee (to reimburse)',

    'create_expense_claim' => 'Create Expense Claim',

    'request_approval' => 'Request Approval',
    'mark_approved'    => 'Mark Approved',
    'approve'          => 'Approve',
    'refuse'           => 'Refuse',

    'reason' => 'Reason',

    'none_provided' => 'none provided',

    'category_and_attachments' => 'Category and attachments',

    'messages' => [
        'marked_pending'   => 'Expense Claim marked as ready for approval!',
        'marked_approved'  => 'Expense Claim marked as approved!',
        'refused'          => 'Expense Claim refused!',
        'marked_cancelled' => 'Expense Claim marked as cancelled!',
        'draft'            => 'This is a <b>DRAFT</b> expense claim and will be reflected to charts after it gets approved.',

        'status' => [
            'approve' => [
                'draft'    => 'Not approved',
                'pending'  => 'Wait for approval',
                'approved' => 'Approved on :date',
                'refused'  => 'Refused for a reason - :reason',
            ],
        ],
    ],
];
