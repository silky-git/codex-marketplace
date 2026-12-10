<?php

return [

    'name'                     => 'Shopificar',
    'description'              => 'Sincroniza tus productos actuales y futuros, clientes y pedidos',

    'sync_text'                 => 'Sincronizar este :type: value',
    'finished'                  => ':type sincronización finalizada',
    'total'                     => 'Total :type: :count',
    'total_all'                 => 'Total de clientes: :clientes, Total de categorías: :categorías, Total de productos: :productos, Total de pedidos: :orders',

    'form' => [
        'url'                   => 'Url',
        'access_token'          => 'Clave de acceso',
        'api_key'               => 'Clave de Api',
        'api_password'          => 'Contraseña de Api',
        'shared_secret'         => 'Secreto compartido',
        'product_category'      => 'Categoría del producto',
        'invoice_category'      => 'Categoría de facturas',
        'sync'  => [
            'title'             => 'Obtener datos actuales',
            'customer'          => 'Todos los clientes',
            'product'           => 'Productos sincronizados',
            'order'             => 'Sincronizar pedidos',
            'all'               => 'Sincronizar todos',
        ]
    ],

    'types' => [
        'customer'              => 'Cliente',
        'product'               => 'Producto',
        'order'                 => 'Pedido',
        'customers'             => 'Clientes',
        'products'              => 'Productos',
        'orders'                => 'Pedidos',
    ],

    'success' => [
        'settings_saved'        => 'Ajustes guardados',
        'transactions_synced'   => 'Transacciones sincronizadas'
    ],

    'error' => [
        'nothing_to_sync'       => 'Nada que mostrar',
        'no_settings'           => 'Por favor, guarde la configuración primero.',
    ],
];
