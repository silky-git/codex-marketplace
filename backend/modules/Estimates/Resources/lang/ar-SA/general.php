<?php

return [

    'estimates'       => 'عروض الاسعار | عرض سعر',
    'estimate_summary' => 'ملخص عرض سعر',
    'description'     => 'حوّل تقدير مُوَافق عليه (الاقتباس) إلى فاتورة بنقرة واحدة فقط على زر.',
    'estimate_number' => 'رقم عرض السعر',
    'estimate_date'   => 'تاريخ عرض السعر',
    'total_price'     => 'السعر الإجمالي',
    'expiry_date'     => 'تاريخ انتهاء الصلاحية',
    'bill_to'         => 'فاتورة إلى',

    'empty' => [
        'estimates' => 'حوّل تقديرًا معتمدًا (عرض أسعار) إلى فاتورة بنقرة واحدة فقط على زر.',
    ],

    'quantity'  => 'الكمية',
    'price'     => 'السعر',
    'sub_total' => 'المجموع الجزئي',
    'discount'  => 'الخصم',
    'tax_total' => 'إجمالي الضريبة',
    'total'     => 'المجموع',

    'item_name' => 'اسم العنصر | أسماء العناصر',

    'show_discount' => 'خصم :discount%',
    'add_discount'  => 'إضافة خصم',
    'discount_desc' => 'من المجموع الجزئي',

    'convert'                  => 'تحويل',
    'convert_to_invoice'       => 'التحويل الى فاتورة',
    'converted_to_invoice'     => 'تم التحويل الى فاتورة :invoice_number',
    'convert_to_sales_order'   => 'قم بالتحويل إلى أمر بيع',
    'converted_to_sales_order' => 'تم تحويله إلى أمر بيع :document_number',
    'created_from_estimate'    => 'تم الانشاء من :type :estimate_number',
    'histories'                => 'سجلات',
    'mark_sent'                => 'التحديد كمرسل',
    'mark_approved_or_refused' => 'الموافقة أو الرفض لعرض الاسعار',
    'mark_approved'            => 'علامة كموافق',
    'mark_refused'             => 'علامة كمرفوض',
    'download_pdf'             => 'تحميل PDF',
    'send_mail'                => 'إرسال بريد إلكتروني',
    'create_estimate'          => 'إنشاء عرض سعر',
    'send_estimate'            => 'إرسال عرض سعر',
    'approve'                  => 'موافقة',
    'refuse'                   => 'رفض',
    'share'                    => 'شارك',
    'all_estimates'            => 'تسجيل الدخول لعرض جميع عروض الاسعار',

    'statuses' => [
        'draft'    => 'مسودة',
        'sent'     => 'تم الإرسال',
        'expired'  => 'منتهية الصلاحية',
        'viewed'   => 'شوهد',
        'approved' => 'تمت الموافقة',
        'refused'  => 'مرفوض',
        'invoiced' => 'تمت فَوتَرَتُه',
    ],

    'messages' => [
        'email_sent'       => 'تم إرسال البريد الإلكتروني الخاص بعرض السعر!',
        'marked_sent'      => 'عرض السعر عُلٍمَ كمرسل!',
        'marked_approved'  => 'عرض السعر عُلٍمَ كموافق عليه!',
        'marked_refused'   => 'عرض السعر عُلٍمَ كمرفوض!',
        'email_required'   => 'لا يوجد بريد إلكتروني لهذا العميل!',
        'expired_estimate' => 'لا يمكن تغيير عرض السعر منتهي!',

        'status' => [
            'created'      => 'تم الإنشاء في :date',
            'viewed'       => 'شوهد',
            'sent'         => [
                'draft' => 'لم يُرسل',
                'sent'  => 'تم الإرسال في :date',
            ],
            'invoiced'     => 'تمت فَوتَرَتُه',
            'not_invoiced' => 'لم تتم فَوتَرَته',
            'approved'     => 'تم الموافقة عليه',
            'refused'      => 'تم رفضه',
            'await_action' => 'في انتظار عمل الاتصال',
        ],
    ],
];
