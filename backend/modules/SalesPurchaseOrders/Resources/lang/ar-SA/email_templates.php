<?php

return [
  'title' => 'قوالب البريد الإلكتروني',
  'sales_order_new_customer' => [
    'subject' => '{sales_order_number} أمر المبيعات الذي تم إنشاؤه',
    'body' => 'عزيزي {customer_name}' .
      '<br / ><br / >' .
      'شكرا لاهتمامك بخدماتنا يرجى العثور على أمر التوريد المرفق مع هذا البريد' .
      '<br / ><br / >' .
      '-------------------------------------------------' .
      '<br / >' .
      'المبلغ: <strong>{sales_order_total}</strong>' .
      '<br / >' .
      'التاريخ: <strong>{sales_order_issued_at}</strong>' .
      '<br / >' .
      'رقم أمر التوريد: <strong>{sales_order_number}</strong>' .
      '<br / >' .
      '-------------------------------------------------' .
      '<br / ><br / >' .
      "لا تتردد في الاتصال بنا لأي سؤال." .
      '<br /><br />' .
      "أفضل التحيات," .
      '<br / >' .
      '{company_name}',
  ],
  'purchase_order_new_vendor' => [
    'subject' => '{purchase_order_number} أمر الشراء الذي تم إنشاؤه',
    'body' => 'عزيزي {vendor_name}' .
      '<br / ><br / >' .
      "يرجى العثور على أمر الشراء المرفق مع هذا البريد." .
      '<br / ><br / >' .
      '-------------------------------------------------' .
      '<br / >' .
      'المبلغ: <strong>{purchase_order_total}</strong>' .
      '<br / >' .
      'التاريخ: <strong>{purchase_order_issued_at}</strong>' .
      '<br / >' .
      'رقم أمر الشراء: <strong>{purchase_order_number}</strong>' .
      '<br / >' .


      '-------------------------------------------------' .
      '<br / ><br / >' .
      'أرجوكم ذهبوا من خلاله وتأكدوا من الأمر ونحن نتطلع إلى العمل معكم مرة أخرى' .
      '<br / ><br / >' .
      "أفضل التحيات," .
      '<br / >' .
      '{company_name}',
  ],
];
