<?php

return [

    'credit_note_number'      => 'رقم إشعار الدائن',
    'document_number'         => 'رقم إشعار الدائن',
    'credit_note_date'        => 'تاريخ إشعار الدائن',
    'issued_at'               => 'تاريخ إشعار الدائن',
    'total_price'             => 'السعر الإجمالي',
    'issue_date'              => 'تاريخ الإصدار',
    'related_invoice_number'  => 'رقم الفاتورة',
    'bill_to'                 => 'إشعار دائن إلى',

    'quantity'                => 'كمية',
    'price'                   => 'سعر',
    'sub_total'               => 'المجموع الفرعي',
    'discount'                => 'خصم',
    'item_discount'           => 'خصم البند',
    'tax_total'               => 'إجمالي الضريبة',
    'total'                   => 'مجموع',

    'item_name'               => 'اسم العنصر| أسماء العناصر',

    'credit_customer_account' => 'حساب العميل الائتماني',
    'show_discount'           => ':discount% تخفيض',
    'add_discount'            => 'إضافة خصم',
    'discount_desc'           => 'من المجموع الفرعي',

    'customer_credited_with'  => ':customer أئتمان ب :amount',
    'credit_cancelled'        => ':amount الغاء الائتمان',
    'refunded_customer_with'  => 'إرجاع :customer ب :amount',
    'refund_to_customer'      => 'استرجاع المبلغ للعميل',

    'histories'               => 'سجل العمليات',
    'type'                    => 'نوع',
    'credit'                  => 'اجل',
    'refund'                  => 'استرجاع',
    'make_refund'             => 'اعمل استرجاع',
    'mark_sent'               => 'علامة مرسلة',
    'mark_viewed'             => 'علامة تم عرضها',
    'mark_cancelled'          => 'علامة ملغاة',
    'download_pdf'            => 'تحميل PDF',
    'send_mail'               => 'ارسال ايميل',
    'all_credit_notes'        => 'تسجيل الدخول لعرض جميع الملاحظات الائتمانية',
    'create_credit_note'      => 'إنشاء إشعار دائن',
    'send_credit_note'        => 'إرسال إشعار دائن',
    'timeline_sent_title'     => 'إرسال إشعار دائن',
    'refund_customer'     => 'العميل المسترد',
    'amount_available'    => 'المبلغ المتاح',
    'refunds_made'        => 'المبالغ المعادة',

    'refund_transaction' => 'استرداد ل :amount تم باستخدام :account.',

    'statuses' => [
        'draft'     => 'مسودة',
        'sent'      => 'ارسال',
        'viewed'    => 'مشاهده',
        'approved'  => 'مصدق',
        'partial'   => 'جزئي',
        'cancelled' => 'الغاء',
    ],

    'messages' => [
        'email_sent'       => 'تم إرسال البريد الإلكتروني لمذكرة الائتمان!',
        'marked_sent'      => 'إشعار الدائن الذي تم وضع علامة عليه كمرسل!',
        'marked_viewed'    => 'إشعار الدائن الذي تم وضع علامة عليه كمعرض!',
        'marked_cancelled' => 'إشعار الدائن الذي تم وضع علامة عليه على أنه ملغي!',
        'refund_was_made'  => 'تم استرداد!',
        'email_required'   => 'لا يوجد عنوان بريد إلكتروني لهذا العميل!',
        'draft'            => 'هذا هو <b>مسودة</b> إشعار الائتمان وسوف تنعكس على الرسوم البيانية بعد أن يحصل على إرسالها.',

        'status' => [
            'created' => 'تم الإنشاء في :date',
            'viewed'  => 'مشاهده',
            'send'    => [
                'draft' => 'لم يتم الارسال ',
                'sent'  => 'تم الإرسال إلى :date',
            ],
        ],
    ],

];
