<?php

return [

    'invoice_number'        => 'رقم فاتورة البيع',
    'invoice_date'          => 'تاريخ فاتورة البيع',
    'title'                 => 'فاتورة ضريبية',
    'invoice_amount'        => 'مبلغ فاتورة البيع',

    'total_price'           => 'السعر الإجمالي',
    'due_date'              => 'تاريخ الاستحقاق',
    'order_number'          => 'رقم الطلب',
    'bill_to'               => 'فاتورة الشراء إلى',
    'cancel_date'           => 'تاريخ الإلغاء',

    'quantity'              => 'الكمية',
    'price'                 => 'السعر',
    'sub_total'             => 'المجموع الجزئي',
    'discount'              => 'الخصم',
    'item_discount'         => 'خصم على هذه المنتجات',
    'tax_total'             => 'إجمالي الضريبة',
    'total'                 => 'الإجمالي',
    "total_discounts"       => " إجمالي الخصومات",
    'total_after_discount'  => 'الاجمالي بعد الخصم',
    'amount_due'            => 'المبلغ المتبقي',

    'item_name'             => 'اسم الصنف|أسماء الأصناف',
    'recurring_invoices'    => 'فاتورة متكررة|الفواتير المتكررة',

    'show_discount'         => 'خصم :discount%',
    'add_discount'          => 'إضافة خصم',
    'discount_desc'         => 'من المجموع الجزئي',

    'payment_due'           => 'استحقاق الدفع',
    'paid'                  => 'مدفوع',
    'histories'             => 'سجلات',
    'payments'              => 'المدفوعات',
    'add_payment'           => 'إضافة الدفع',
    'mark_paid'             => 'التحديد كمدفوع',
    'mark_sent'             => 'التحديد كمرسل',
    'mark_viewed'           => 'وضع علامة مشاهدة',
    'mark_cancelled'        => 'العلامه ألغيت',
    'download_pdf'          => 'تحميل PDF',
    'send_mail'             => 'إرسال بريد إلكتروني',
    'all_invoices'          => 'سجّل الدخول لعرض جميع الفواتير',
    'create_invoice'        => 'انشئ فاتورة',
    'send_invoice'          => 'أرسل فاتورة',
    'get_paid'              => 'إحصل عالمبلغ',
    'accept_payments'       => 'قبول المدفوعات اﻹلكترونية',
    'payment_received'      => 'تم تلقي الدفعة',

    'form_description' => [
        'billing'           => 'تظهر تفاصيل الفواتير في فاتورتك. يتم استخدام تاريخ الفاتورة في لوحة المعلومات والتقارير. حدد التاريخ الذي تتوقع أن يتم الدفع لك فيه باعتباره تاريخ الاستحقاق.',
    ],

    'messages' => [
        'email_required'    => 'لا يوجد عنوان البريد إلكتروني لهذا العميل!',
        'draft'             => 'هذه <b>مسودة</b> الفاتورة و سوف تظهر في النظام بعد ارسالها.',

        'status' => [
            'created'       => 'أنشئت في :date',
            'viewed'        => 'شُوهدت',
            'send' => [
                'draft'     => 'لم يتم اﻹرسال',
                'sent'      => 'أُرسلت في :date',
            ],
            'paid' => [
                'await'     => 'في انتظار الدفع',
            ],
        ],
    ],

    'slider' => [
        'create'            => ':user إنشاء هذه الفاتورة في :date',
        'create_recurring'  => ':user أنشأ هذا النموذج المتكرر في :date',
        'schedule'          => 'تكرار كل :interval :frequency منذ :date',
        'children'          => ':count تم إنشاء الفواتير تلقائيًا',
    ],

    'share' => [
        'show_link'         => 'يمكن لعميلك عرض الفاتورة على هذا الرابط',
        'copy_link'         => 'انسخ الرابط وشاركه مع عميلك.',
        'success_message'   => 'تم نسخ الرابط الى!',
    ],

    'sticky' => [
        'description'       => 'أنت تقوم بمعاينة كيف يشاهد العميل الفواتير على الويب .',
    ],

    'tip' => 'بقشيش',
    'service_charge' => 'تكلفه الخدمه',
    'delivery_cost' => 'تكلفة التوصيل',
    'tax' => 'الضريبة',
    'batch_number' => 'رقم الباتش',
    'expire_date' => 'تاريخ الانتهاء',
    'production_date' => 'تاريخ الانتاج',
];
