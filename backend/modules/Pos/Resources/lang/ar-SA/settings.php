<?php

return [

    'bank_card_payment_method' => [
        'name'        => 'بطاقة مصرفية',
        'description' => 'الدفع ببطاقة مصرفية. تُستخدم طريقة الدفع هذه في تطبيق نقط البيع.',
    ],

    'categories' => [
        'pos_sale'   => 'بيع نقاط البيع',
        'pos_change' => 'المتبقي نقاط البيع',
    ],

    'accounts' => [
        'cash' => 'نقدي',
        'bank' => 'بنك',
    ],

    'order' => [
        'prefix' => 'بادئة الرقم',
        'digit'  => 'عدد الارقام',
        'next'   => 'الرقم التالي',
    ],

    'cash' => [
        'payments_by_cash' => 'المدفوعات نقدا',
    ],

    'card' => [
        'payments_by_card' => 'المدفوعات عن طريق البطاقة',
    ],

    'general' => [
        'other'                        => 'آخرى',
        'inventory_integration'        => 'الربط بالمخزون',
        'guest_customer'               => 'عميل ضيف',
        'sale_category'                => 'فئة البيع',
        'change_category'              => 'فئة المتبقي',
        'printer_paper_size'           => 'حجم ورق الطابعة',
        'use_paper_cutter'             => 'استخدم أداة قص الورق',
        'show_logo_in_receipt'         => 'إظهار شعار الشركة في الإيصال',
        'use_barcode_scanner'          => 'استخدم ماسح الباركود',
        'validate_managers_access'          => 'توثيق وصول المديرين',
        'enable_inventory_integration' => 'تمكين الربط بالمخزون',
        "enable_soft_pos"              => "تمكين نقاط البيع النسيجية",
        "display_customer_name"        => "عرض اسم العميل",
        "display_customer_tax_number"  => "عرض رقم ضريبة العميل",
        "display_customer_address"     => "عرض عنوان العميل",
        "display_sales_orders"         => "عرض قائمة طلبات البيع في فواتير الضرائب",
        "allow_cashier_to_override_sale_price_in_pos" => "السماح للكاشير بتغيير سعر بيع المنتجات من نقطه البيع",
    ],

    'inventory' => [
        'assign_warehouses_to_salesclerks' => 'تخصيص المستودعات لموظفي المبيعات',
    ],

    'email' => [
        'templates' => [
            'order_receipt_customer' => 'نموذج استلام الطلب (تم إرساله للعميل)',
        ],
    ],

    'form_description' => [
        'general'               => 'قم بتعيين الإعدادات الافتراضية لتنسيق أرقام الطلبات الخاصة بك.',
        'payments_by_cash'      => 'تحديد الإعدادات الافتراضية للمعاملات التي تتم نقدًا.',
        'payments_by_card'      => 'تحديد الإعدادات الافتراضية للمعاملات التي تتم بواسطة البطاقة.',
        'other'                 => 'الإعدادات الافتراضية الأخرى لنقاط البيع.',
        'inventory_integration' => 'تتوفر الإعدادات عند تثبيت تطبيق المخزون وتمكينه.',
    ],
    'deliverect' => [
        'client_id' => 'Client ID',
        'client_secret' => 'Client Secret',
        'deliverect' => 'Deliverect',
        'deliverect_settings' => 'Deliverect اعدادات',
        'deliverect_sync_products_webhook_url' => 'Deliverect Sync Products Webhook URL',
        'deliverect_create_order_webhook_url' => 'Deliverect Create Order Webhook URL',
        'account_id' => 'Account ID',
        'location_id' => 'Location ID',
        'external_location_id' => 'External Location ID',
        'deliverect_register_pos_url' => 'Deliverect Register POS URL',
    ],
    'stcpay' => [
        'clientcode' => 'StcPay client code'
    ],

    "shift" => [
        "title" => "فترات الوردية",
        "description" => "إنشاء وإدارة فترات الوردية",

        "start" => "بداية الوقت",
        "end" => "نهاية الوقت",

        "morning" => "صباحا",
        "evening" => "مساء",
    ],

    "contact_us" => "تواصل معنا",
    "send_the_ticket_us" => "أرسل التذكرة إلينا بخصوص التعليقات أو الاقتراحات أو الأخطاء",

    "exhibition_integration" => [
        "title" => "مراسلات المعارض",
        "description" => "تكامل مراسلات المعارض: هذه الميزة مخصصة فقط للمعارض. إذا لم يكن هذا ينطبق، يرجى تجاهل هذه الميزة.",
        "exhibition_client_secret" => "سر العميل للمعرض",
        "exhibition_client_id" => "معرف العميل للمعرض",
        "exhibition_port_code" => "كود المنفذ للمعرض",
        "exhibition_declaration_number" => "رقم التصريح بالمعرض",
        "exhibition_declaration_date" => "تاريخ التصريح بالمعرض",

    ],
    "pos_serial_number" => "رقم التسلسلي لنقاط البيع",

    "nami" => [
        "title" => "تكوين نامي للطرفية",
        "description" => "إذا كنت قد اشتركت في طرفية نامي باستخدام طرفية نامي POS، قم بتكوين الإعدادات المطلوبة. في غير ذلك، اتركها كما هي.",
        "enable_nami" => "تمكين نامي",
        "terminal_ip_address" => "عنوان IP للطرفية",
        "terminal_port" => "منفذ الطرفية",
        "cash_register_no" => "رقم الكاش ريجستر:",
        "ecr_reference_no" => "رقم مرجعي ECR:",
    ],


"bank_transfer" => [
    "name" => "تحويل بنكي",
    "description" => "الدفع عن طريق التحويل البنكي. تُستخدم طريقة الدفع هذه في تطبيق نقاط البيع.",
],

"pos_invoice_footer" => "تذييل فاتورة نقاط البيع",
];
