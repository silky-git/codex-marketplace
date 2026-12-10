<?php

return [

    'debit_note_number' => "رقم الملاحظة المدينية",
    'document_number' => "رقم الملاحظة المدينية",
    'debit_note_date' => "تاريخ الملاحظة المدينة",
    'issued_at' => "تاريخ الملاحظة المدينة",
    'total_price' => "السعر الإجمالي",
    'issue_date' => "تاريخ المشكلة",
    'related_bill_number' => "رقم الفاتورة",
    'debit_note_to' => "إشعار المدين إلى",
    'contact_info' => "إشعار المدين إلى",

    'quantity'                    => 'الكمية',
    'price'                       => 'السعر',
    'sub_total'                   => 'المجموع الفرعي',
    'discount'                    => 'الخصم',
    'item_discount'               => 'خصم البند',
    'tax_total'                   => 'مجموع الضريبة',
    'total'                       => 'المجموع',

    'item_name'                   => 'اسم العنصر| أسماء العناصر',

    'show_discount'               => ':discount% Discount',
    'add_discount'                => 'اضافة خصم',
    'discount_desc'               => 'من المجموع الفرعي',

    'refund_from_vendor'          => 'استرداد الأموال من مورد',
    'received_refund_from_vendor' => 'تم استلامه :المبلغ كمبلغ معاد من :vendor',

    'histories'                   => 'سجل العمليات',
    'type'                        => 'النوع',
    'refund'                      => 'استرجاع',
    'mark_sent'                   => 'علامة مرسلة',
    'receive_refund'              => 'تلقي استرداد',
    'mark_viewed'                 => 'علامة تم عرضها',
    'mark_cancelled'              => 'علامة ملغاة',
    'download_pdf'                => 'تحميل PDF',
    'send_mail'                   => 'إرسال بريد إلكتروني',
    'all_debit_notes'             => 'تسجيل الدخول لعرض كافة الملاحظات المدين',
    'create_debit_note'           => 'إنشاء إشعار مدين',
    'send_debit_note'             => 'إرسال إشعار المدين',
    'timeline_sent_title'         => 'إرسال إشعار المدين',

    'statuses' => [
        'draft'     => 'مسودة',
        'sent'      => 'ارسال',
        'viewed'    => 'مشاهدة',
        'cancelled' => 'الغاء',
    ],

    'messages' => [
        'email_sent'          => 'تم إرسال البريد الإلكتروني ملاحظة الخصم!',
        'marked_viewed'       => 'ملاحظة الخصم وضعت كما عرضها!',
        'refund_was_received' => 'تم استلام المبلغ المسترد!',
        'email_required'      => 'لا يوجد عنوان بريد إلكتروني لهذا العميل!',
        'draft'               => 'هذه هي <b>مسودة</b> مذكرة خصم وسيتم عكسها على المخططات بعد أن يتم إرسالها.',

        'status' => [
            'created' => 'تم الإنشاء في :date',
            'viewed'  => 'مشاهدة',
            'send'    => [
                'draft' => 'لم يتم الارسال',
                'sent'  => 'تم الإرسال في :date',
            ],
        ],
    ],

];
