<?php

return [
    "description" => "تمكين خيار الدفع القياسي لـ PayTabs. <a href='https://merchant.paytabs.sa/merchant/login' target='_blank' style='color:#021da5'><b>اشترك</b></a> في حساب PayTabs واحصل على بيانات API الخاصة بك.",
    "enabled" => "ممكّن",
    "form" => [
        "profile_id" => [
            "label" => "معرّف ملف التجار",
            "description" => "معرّف ملف التجار الخاص بك، يمكنك العثور على معرّف الملف الشخصي على لوحة تحكم التاجر الخاصة بك في PayTabs."
        ],
        "server_key" => [
            "label" => "مفتاح الخادم",
            "description" => "يمكنك العثور على مفتاح الخادم على لوحة تحكم التاجر الخاصة بك في PayTabs - المطورون - إدارة المفاتيح",
        ],
        "currency" => [
            "label" => "العملة",
            "description" => "عملة المعاملة.",
        ],
    ],
];
