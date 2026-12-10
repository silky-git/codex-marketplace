<?php

return [
  'name' => 'الورديات',
  'description' => 'الورديات',
  'title' => 'نقاط البيع',
  'buttons' =>
  [
    'open_register' => 'افتح الكاشير',
 ],
  'fields' =>
  [
    'amount' => '...نقد بالكاشير',
    'select_branch' => 'اختار الفرع',
 ],
  'close_shift' =>
  [
    'title' => 'إغلاق الوردية',
 ],
  'message' =>
  [
    'success_open' => 'تم فتح الكاشير بنجاح',
    'success_close' => 'تم إغلاق الكاشير بنجاح',
    'already_open' => 'الورديه مفتوحه بالفعل, لا يمكن فتح ورديه جديده',
    'already_close' => 'الورديه مغلقه بالفعل, لا يمكن إغلاق الورديه',
    'register_closed' => 'الكاشير مغلق, يجب فتح الكاشير للمتابعه',
 ],
  'open_shift' => 'فتح الورديه',
  'module' => 'Pos',
    "name" => "الورديات",

    "description" => "الورديات",

    "title" => "نقاط البيع",
    "buttons" => [
        "open_register" => "افتح الكاشير"
    ],
    "fields" => [
        "amount" => "...نقد بالكاشير",
        "select_branch" => "اختار الفرع"
    ],

    "close_shift" => [
        "title" => "إغلاق الورديه",
        "branch_name" => "اسم الفرع",
        "user_name" => "اسم المستخدم",
        "total_sales" => "إجمالي المبيعات",
        'open_amount'   => 'مبلغ فتح الورديه',
        'refund_amount' => 'المبالغ المسترجعة',
        'cash_income_amount' => 'المبالغ المباعة نقداً',
        'card_income_amount' => 'المبالغ المباعة بالبطاقة',
        'cash_expense_amount' => 'المبالغ كباقي للعميل ',
        'cant_close' => "لا يمكن إغلاق الورديه قبل وقت إنتهاء الورديه",
    ],

    "message" => [
        "success_open"  => "تم فتح الكاشير بنجاح",
        "success_close" => "تم إغلاق الكاشير بنجاح",
        "already_open"  => "الورديه مفتوحه بالفعل, لا يمكن فتح ورديه جديده",
        "already_close" => "الورديه مغلقه بالفعل, لا يمكن إغلاق الورديه",
        "register_closed" => "الكاشير مغلق, يجب فتح الكاشير للمتابعه",
    ],

    "open_shift" => "فتح الورديه",
    "close_shift" => "إغلاق الورديه",
];
