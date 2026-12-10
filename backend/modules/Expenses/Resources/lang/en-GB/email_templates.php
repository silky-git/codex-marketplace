<?php

return [

    'pending_expense_claim_notice_approver' => [
        'subject' => '{expense_claim_number} Expense Claim is pending approval',
        'body'    => 'Hello, {approver_name}.<br /><br />There is a new pending <strong>{expense_claim_number}</strong> expense claim.<br /><br />You can see its details from the following link: <a href="{expense_claim_admin_link}">{expense_claim_number}</a>.<br /><br />Best Regards,<br />{company_name}',
    ],

];
