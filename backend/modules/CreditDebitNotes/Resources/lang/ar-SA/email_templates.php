<?php

return [

    'credit_note_new_customer' => [
        'subject' => 'إنشاء إشعار دائن {credit_note_number}',
        'body'    => 'عزيزي {customer_name},<br/><br/>لقد أعددنا إشعار الائتمان التالي لك: <strong>{credit_note_number}</strong>.<br/><br/>يمكنك رؤية تفاصيل إشعار الائتمان من الرابط التالي: <أ href=": {credit_note_guest_link}">{credit_note_number}</a>.<br/><br/>الأمكان الاتصال بنا للحصول على أي سؤال.<br/><br/>بست Regards,<br/>{company_name}',
    ],

    'debit_note_new_customer' => [
        'subject' => 'إنشاء إشعار مدين {debit_note_number}',
        'body'    => 'عزيزي {vendor_name},<br/><br/>لقد أعددنا ملاحظة الخصم التالية لك: <strong>{debit_note_number}</strong>.<br/><br/>يمكنك رؤية تفاصيل الملاحظة المدينة من الارتباط التالي: < href="{debit_note_guest_link}">{debit_note_number}</a>.<br/><br/>الأمكان الاتصال بنا للحصول على أي سؤال.<br/><br/>أجمل التحيات<br/>{company_name}',
    ],

];
