<?php

return [
    'name'                          => 'العناصر المركبة',
    'description'                   => 'تتبع المواد الخام',

    'composite_items'               => 'العنصر المركب|العناصر المركبة',
    'quantity'                      => 'الكمية',
    'estimate_stock'                => 'تقدير المخزون',

    'reports' => [
        'name' => [
            'sale_summary'          => 'ملخص المبيعات',
            'invoice_amount'        => 'مبلغ الفاتورة',
        ],
        'description' => [
            'sale_summary'          => '',
            'invoice_amount'        => 'تقارير مبالغ الفواتير للبائع',
        ],
    ],

    'empty' => [
        'composite_items'           => 'تتبع المواد الخام',
    ],

    'actions' => [
        'new'    =>    'ادخل التفاصيل او قم بانشاء عنصر جديد :type',
        'import' => 'استيراد ملف :type بضغطه واحده',
    ],

    'type' => 'النوع',
    'prepare_on_demand' => 'يجهز عند الطلب',
    'pre_prepared' => 'مجهز مسبقا',
];
