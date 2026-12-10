<?php

return [

    'name'                     => 'Shopify',
    'description'              => 'Sync your current and future products, customers, and orders',

    'sync_text'                 => 'Sync this :type: :value',
    'finished'                  => ':type sync finished',
    'total'                     => 'Total :type count: :count',
    'total_all'                 => 'Total Customers: :customers, Total Products: :products, Total Orders: :orders',

    'form' => [
        'url'                   => 'Online Store Url',
        'url_placeholder'       => 'yourwebsite',
        'access_token'          => 'Access Token',
        'api_key'               => 'Api Key',
        'api_password'          => 'Api Password',
        'shared_secret'         => 'Shared Secret',
        'product_category'      => 'Products Category',
        'invoice_category'      => 'Invoices Category',
        'sync'  => [
            'title'             => 'Get Current Data',
            'customer'          => 'Sync Customers',
            'product'           => 'Sync Products',
            'order'             => 'Sync Orders',
            'all'               => 'Sync All',
        ]
    ],

    'types' => [
        'customer'              => 'Customer',
        'product'               => 'Product',
        'order'                 => 'Order',
        'customers'             => 'Customers',
        'products'              => 'Products',
        'orders'                => 'Orders',
    ],

    'success' => [
        'settings_saved'        => 'Setting saved',
        'transactions_synced'   => 'Transactions synced'
    ],

    'error' => [
        'nothing_to_sync'       => 'Nothing to sync',
        'no_settings'           => 'Please, save the settings first.',
    ],
];
