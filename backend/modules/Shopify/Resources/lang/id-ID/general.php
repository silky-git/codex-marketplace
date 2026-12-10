<?php

return [

    'name'                     => 'Shopify',
    'description'              => 'Sinkronkan produk, pelanggan, dan pesanan Anda saat ini dan mendatang',

    'sync_text'                 => 'Sinkronkan :type: ini :nilai',
    'finished'                  => 'Sinkronisasi :type selesai',
    'total'                     => 'Perhitungan total :type : :count',
    'total_all'                 => 'Total Pelanggan: :customers, Total Produk: :products, Total Pesanan: :orders',

    'form' => [
        'url'                   => 'Url',
        'access_token'          => 'Token Akses',
        'api_key'               => 'Kunci Api',
        'api_password'          => 'Kata sandi Api',
        'shared_secret'         => 'Rahasia bersama',
        'product_category'      => 'Kategori Produk',
        'invoice_category'      => 'Kategori Faktur',
        'sync'  => [
            'title'             => 'Dapatkan Data Terkini',
            'customer'          => 'Sinkronkan Pelanggan',
            'product'           => 'Sinkronkan Produk',
            'order'             => 'Sinkronkan Pesanan',
            'all'               => 'Sinkronkan Semua',
        ]
    ],

    'types' => [
        'customer'              => 'Pelanggan',
        'product'               => 'Produk',
        'order'                 => 'Urut',
        'customers'             => 'Pelanggan',
        'products'              => 'Produk',
        'orders'                => 'Pesanan',
    ],

    'success' => [
        'settings_saved'        => 'Pengaturan tersimpan',
        'transactions_synced'   => 'Transaksi tersinkronisasi'
    ],

    'error' => [
        'nothing_to_sync'       => 'Tidak ada untuk disinkronkan',
        'no_settings'           => 'Harap simpan pengaturan terlebih dahulu.',
    ],
];
