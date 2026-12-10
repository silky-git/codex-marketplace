<?php

return [

    'pending_expense_claim_notice_approver' => [
        'subject' => '{expense_claim_number} مطالبة المصروفات معلقة للموافقة',
        'body'    => 'مرحبا، {approver_name}.<br/><br/>هناك <strong> معلق جديد{expense_claim_number}</strong> المطالبة بالمصروفات.<br/><br/>يمكنك الاطلاع على تفاصيله من الارتباط التالي : < href = "{expense_claim_admin_link}">{expense_claim_number}</a>.<br /><br/>بست التحيات،<br/>{company_name}',
    ],

];
