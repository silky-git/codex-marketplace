<?php

return [

    'whoops'              => 'المعذرة...',
    'hello'               => 'مرحباً!',
    'salutation'          => 'مع التحية،<br> :company_name',
    'subcopy'             => 'إذا كنت تواجه مشكلة في الضغط على زر ":text"، يمكنك نسخ ولصق الرابط أدناه إلى المتصفح الخاص بك: [:url](:url)',
    'mark_read'           => 'تعليم كمقروء',
    'mark_read_all'       => 'تعليم كمقروء للكل',
    'empty'               => 'لا توجد إشعارات!',
    'new_apps'            => ':app متاح <a href=":url">اطلع عليه الان</a>!',

    'update' => [

        'mail' => [

            'title'         => '⚠️ فشل التحديث في :domain',
            'description'   => 'التحديث :alias من :current_version الى :new_version فشل في <strong>:step</strong> بالخطوة رسالة التالية: :error_message',

        ],

        'slack' => [

            'description'   => 'فشل التحديث في :domain',

        ],

    ],

    'import' => [

        'completed' => [

            'title'         => 'اكتمل الاستيراد',
            'description'   => 'اكتمل الاستيراد والسجلات متاحة في لوحت التحكم.',

        ],

        'failed' => [

            'title'         => 'فشل الاستيراد',
            'description'   => 'تعذر استيراد الملف بسبب المشكلات التالية:',

        ],
    ],

    'export' => [

        'completed' => [

            'title'         => 'التصدير جاهز',
            'description'   => 'ملف التصدير جاهز للتنزيل من الرابط التالي:',

        ],

        'failed' => [

            'title'         => 'فشل التصدير',
            'description'   => 'تعذر إنشاء ملف التصدير بسبب المشكلة التالية:',

        ],

    ],

    'menu' => [

        'export_completed' => [

            'title'         => 'التصدير جاهز',
            'description'   => '<strong>:type</strong> ملف التصدير جاهز ل <a href=":url" target="_blank"><strong>للتحميل</strong></a>.',

        ],

        'export_failed' => [

            'title'         => 'فشل التصدير',
            'description'   => 'تعذر إنشاء ملف التصدير بسبب المشكلة التالية: :issues',

        ],

        'import_completed' => [

            'title'         => 'اكتمل الاستيراد',
            'description'   => '<strong>:type</strong> سطر <strong>:count</strong> تم استيراد البيانات بنجاح.',

        ],

        'new_apps' => [

            'title'         => 'تطبيق جديد',
            'description'   => '<strong>:name</strong> التطبيق جاهز. تستطيع <a href=":url">الضغط هنا</a> لمعرفة التفاصيل.',

        ],

        'invoice_new_customer' => [

            'title'         => 'فاتورة جديدة',
            'description'   => '<strong>:invoice_number</strong> تم إنشاء الفاتورة. تستطيع <a href=":invoice_portal_link">الضغط هنا</a> لمعرفة التفاصيل والمضي قدما في الدفع.',

        ],

        'invoice_remind_customer' => [

            'title'         => 'فاتورة متأخرة',
            //'description'   => '<strong>:invoice_number</strong> الفاتورة كانت مستحقة <strong>:invoice_due_date</strong>. تستطيع <a href=":invoice_portal_link">الضغط هنا</a> لمعرفة التفاصيل والمضي قدما في الدفع.',
            'description'   => '<strong>:customer_name</strong> لديه دفعة مستحقة لـ <strong>:invoice_number</strong>، ومبلغها <strong>:amount</strong> في التاريخ <strong>:invoice_due_date</strong>',

        ],

        'invoice_remind_admin' => [

            'title'         => 'فاتورة متأخرة',
            // 'description'   => '<strong>:invoice_number</strong> الفاتورة كانت مستحقة <strong>:invoice_due_date</strong>. تستطيع <a href=":invoice_admin_link">الضغط هنا</a> لمعرفة التفاصيل.',
            'description'   => '<strong>:customer_name</strong> لديه دفعة مستحقة لـ <strong>:invoice_number</strong>، ومبلغها <strong>:amount</strong> في التاريخ <strong>:invoice_due_date</strong>',

        ],

        'invoice_recur_customer' => [

            'title'         => 'فاتورة متكررة جديدة',
            'description'   => '<strong>:invoice_number</strong> يتم إنشاء الفاتورة بناءً على دائرتك المتكررة. تستطيع <a href=":invoice_portal_link">الضغط هنا</a> لمعرفة التفاصيل والمضي قدما في الدفع.',

        ],

        'invoice_recur_admin' => [

            'title'         => 'فاتورة متكررة جديدة',
            'description'   => '<strong>:invoice_number</strong> يتم إنشاء الفاتورة على أساس <strong>:customer_name</strong> دائرة متكررة. تستطيع <a href=":invoice_admin_link">الضغط هنا</a> لمعرفة التفاصيل.',

        ],

        'invoice_view_admin' => [

            'title'         => 'تم مشاهدة الفاتورة',
            'description'   => '<strong>:customer_name</strong> لقد شاهد <strong>:invoice_number</strong> الفاتورة. تستطيع<a href=":invoice_admin_link">الضغط هنا</a> لمعرفة التفاصيل.',

        ],

        'revenue_new_customer' => [

            'title'         => 'تم استلام الدفعة',
            'description'   => 'شكرا لك على الدفع <strong>:invoice_number</strong> الفاتورة. تستطيع <a href=":invoice_portal_link">الضغط هنا</a> لمعرفة التفاصيل.',

        ],

        'invoice_payment_customer' => [

            'title'         => 'تم استلام الدفعة',
            'description'   => 'شكرا لك على الدفع <strong>:invoice_number</strong> الفاتورة. تستطيع <a href=":invoice_portal_link">الضغط هنا</a> لمعرفة التفاصيل.',

        ],

        'invoice_payment_admin' => [

            'title'         => 'تم استلام الدفعة',
            'description'   => ':customer_name الدفع المسجل لـ <strong>:invoice_number</strong> الفاتورة. تستطيع <a href=":invoice_admin_link">الضغط هنا</a> لمعرفة التفاصيل.',

        ],

        'bill_remind_admin' => [

            'title'         => 'فاتورة متأخرة',
           // 'description'   => '<strong>:bill_number</strong> كان الفاتورة مستحقة <strong>:bill_due_date</strong>. تستطيع <a href=":bill_admin_link">الضغط هنا</a> لمعرفة التفاصيل.',
           'description' => 'لديك دفعة مستحقة بقيمة <strong>:bill_number</strong>، ومبلغها <strong>:bill_due_date</strong> في التاريخ <strong>:bill_due_date</strong> للمورد <strong>:vendor_name</strong>',

        ],

        'bill_recur_admin' => [

            'title'         => 'فاتورة متكررة جديدة',
            'description'   => '<strong>:bill_number</strong> تم إنشاء الفاتورة على أساس <strong>:vendor_name</strong> دائرة متكررة. تستطيع <a href=":bill_admin_link">الضغط هنا</a> لمعرفة التفاصيل.',

        ],

    ],

    'messages' => [

        'mark_read'             => ':type يقرأ هذا الأشعار!',
        'mark_read_all'         => ':type  قراءة جميع الأشعارات!',

    ],

];
