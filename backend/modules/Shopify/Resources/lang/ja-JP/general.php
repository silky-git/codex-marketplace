<?php

return [

    'name'                     => 'Shopify',
    'description'              => 'Sync your current and future products, customers, and orders',

    'form' => [
        'url'                   => 'Url',
        'access_token'          => 'アクセス トークン',
        'api_key'               => 'Api キー',
        'api_password'          => 'Apiパスワード',
        'shared_secret'         => '共有秘密',
        'product_category'      => '製品カテゴリ',
        'invoice_category'      => '請求書カテゴリ',
        'sync'                  => [
            'title'    => '現在のデータを取得する',
            'customer' => '顧客を同期',
            'product'  => '同期製品',
            'order'    => '同期注文',
            'all'      => '全て同期',
        ]
    ],

    'types' => [
        'customer'  => 'カスタマー',
        'product'   => '品名',
        'order'     => 'オーダー',
        'customers' => 'お客様',
        'products'  => '製品',
        'orders'    => '注文',
    ],

    'sync_text' => 'これを同期 :タイプ: :値',
    'finished'  => '：タイプ同期が終了しました',
    'total'     => '合計 :タイプカウント: :カウント',
    'total_all' => '総顧客: :顧客, 合計製品: :製品, 合計注文: :オーダー',

    'success' => [
        'settings_saved'        => '設定を保存しました',
        'transactions_synced'   => '同期されたトランザクション'
    ],

    'error' => [
        'nothing_to_sync'       => '同期するものはありません',
        'no_settings'           => '最初に設定を保存してください。',
    ],
];
