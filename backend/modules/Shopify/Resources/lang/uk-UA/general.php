<?php

return [

    'name'                     => 'Shopify',
    'description'              => 'Синхронізуйте ваші поточні та майбутні продукти, клієнтів та замовлення',

    'sync_text'                 => 'Показати це :type: :value',
    'finished'                  => ':type синхронізацію завершено',
    'total'                     => 'Разом :type підрахунків: :count',
    'total_all'                 => 'Разом Покупців: :customers, Разом Товарів: :products, Разом Замовлень: :orders
',

    'form' => [
        'url'                   => 'Url-адреса онлайн-магазина',
        'url_placeholder'       => 'ваш вебсайт',
        'access_token'          => 'Маркер доступу',
        'api_key'               => 'Api ключ',
        'api_password'          => 'Api Пароль',
        'shared_secret'         => 'Поділитись Секретом',
        'product_category'      => 'Категорії товарів',
        'invoice_category'      => 'Категорії Рахунків',
        'sync'  => [
            'title'             => 'Отримати поточні дані',
            'customer'          => 'Показати клієнтів',
            'product'           => 'Показати Товари',
            'order'             => 'Показати Замовлення',
            'all'               => 'Показати Всі',
        ]
    ],

    'types' => [
        'customer'              => 'Клієнт',
        'product'               => 'Товар',
        'order'                 => 'Замовлення',
        'customers'             => 'Клієнти',
        'products'              => 'Товари',
        'orders'                => 'Замовлення',
    ],

    'success' => [
        'settings_saved'        => 'Налаштування збережено',
        'transactions_synced'   => 'Операції показано'
    ],

    'error' => [
        'nothing_to_sync'       => 'Нічого показати',
        'no_settings'           => 'Будь-ласка, спочатку збережіть налаштування.',
    ],
];
