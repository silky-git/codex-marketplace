<?php

return [

    'name' => 'مندوب المبيعات',
    'description' => 'يتبع المبيعات التي تم إجراؤها من قبل مندوب المبيعات من التقارير',

    'default_position' => 'المنصب الافتراضي',

    'reports' => [
        'name' => [
            'invoice_count' => 'عدد الفواتير',
            'invoice_amount' => 'مجموع مبالغ الفواتير',
        ],
        'description' => [
            'invoice_count' => 'تقرير عدد الفواتير لمندوب المبيعات',
            'invoice_amount' => 'تقرير مجموع مبالغ الفواتير لمندوب المبيعات',
        ],
    ]
];
