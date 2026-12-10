<?php

return [

    'name' => 'الصندوق|الصناديق',
    'fields' => [
        'warehouse_id' => 'المستودع',
        'shelve_id' => 'الرف',
        'code' => 'الكود',
        'length' => 'الطوق',
        'width' => 'العرض',
        'height' => 'الإرتفاع',
        'is_active' => 'الحالة',
        'in_cm' => 'الأبعاد يجب أن تكون بالـ cm',
    ],
    'api_messages' => [
        'item_assigned_to_bin' => 'تم تعيين العنصر إلى موقع الصندوق!',
        'item_unassigned_to_bin' => 'تم إلغاء تعيين العنصر من موقع الصندوق!',
    ]
];
