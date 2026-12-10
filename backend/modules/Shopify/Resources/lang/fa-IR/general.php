<?php

return [

    'name'                     => 'خرید کنید',
    'description'              => 'محصولات، مشتریان و سفارشات فعلی و بعدی خود را همگام سازی کنید',

    'sync_text'                 => 'همگام سازی :type: مقدار',
    'finished'                  => 'همگام سازی به پایان رسید',
    'total'                     => 'مجموع :count: :type count',
    'total_all'                 => 'کل مشتریان: :customers, کل محصولات: :products, کل سفارشات: :orders',

    'form' => [
        'url'                   => 'آدرس وب سایت',
        'access_token'          => 'دسترسی به توکن',
        'api_key'               => 'کلید Api',
        'api_password'          => 'کلمه عبور Api',
        'shared_secret'         => 'رمز مشترک',
        'product_category'      => 'دسته بندی محصولات',
        'invoice_category'      => 'دسته بندی فاکتورها',
        'sync'  => [
            'title'             => 'دریافت اطلاعات فعلی',
            'customer'          => 'همگام سازی مشتریان',
            'product'           => 'همگام سازی محصولات',
            'order'             => 'همگام سازی سفارشات',
            'all'               => 'همگام سازی کامل',
        ]
    ],

    'types' => [
        'customer'              => 'مشتری',
        'product'               => 'محصول',
        'order'                 => 'سفارش',
        'customers'             => 'مشتری',
        'products'              => 'محصولات',
        'orders'                => 'سفارشات',
    ],

    'success' => [
        'settings_saved'        => 'تنظیمات ذخیره شد',
        'transactions_synced'   => 'تراکنش ها همگام سازی شد'
    ],

    'error' => [
        'nothing_to_sync'       => 'موردی برای همگام سازی یافت نشد',
        'no_settings'           => 'لطفا ابتدا تنظیمات را ذخیره کنید.',
    ],
];
