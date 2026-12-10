<?php

return [
    'description' => 'تخصيص بادئة أمر البيع, الرقم, المصطلحات, تذييل الخ',
    'invoice_number' => 'رقم أمر البيع',
    'invoice_date' => 'تاريخ أمر البيع',
    'expected_shipment_date' => 'تاريخ الشحن المتوقع',
    'order_number' => 'رقم المرجعي',
    'create_sales_order' => 'إنشاء أمر مبيعات',
    'send_invoice' => 'إرسال أمر البيع',
    'amount_due' => 'المبلغ',
    'confirm_sales_orders' => 'تأكيد أمر البيع',
    'mark_confirmed' => 'تأكيد أمر البيع',
    'convert_to_invoice' => 'تحويل إلى فاتورة',
    'convert_to_purchase_order' => 'تحويل إلى أمر شراء',
    'summary_report_type' => 'ملخص أمر البيع',
    'summary_report_description' => 'ملخص أمر البيع الشهري من قبل العملاء',
    'messages'                   => [
        'draft' => 'هذا أمر مبيعات <b>مسودة</b> وسينعكس على المخططات بعد إرساله.',
        "already_invoiced" => "تم فوترة أمر البيع هذا بالفعل",
    ],
    'statuses' => [
        'draft' => 'مسودة',
        'sent' => 'مرسل',
        'invoiced' => 'مفوتر',
        'not_invoiced' => 'غير مفوترة',
        'confirmed' => 'مؤكد',
        'not_confirmed' => 'غير مؤكد',
        'cancelled' => 'ملغاة',
    ],

    'bill_to' => 'أمر البيع إلى'
];
