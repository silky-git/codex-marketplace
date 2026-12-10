<?php

return [
    'title'                    => 'قوالب البريد الإلكتروني',
    'statement_remind_vendor' => [
        'subject' => 'بيان تذكير إشعار',
        'body'    => 'عزيزي {vendor_name},' .
                     '<br /><br />' .
                     'هذا إشعار <strong> البيان </ strong>.' .
                     '<br /><br />' .
                     'كشف الحساب الختامي من {from_date} الى {to_date} هو {statement_closing_balance}.'
                     .
                     '<br /><br />' .
                     'تحياتي الحارة,' .
                     '<br />' .
                     '{company_name}',
    ],
];
