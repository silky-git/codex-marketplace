<?php

return [

    'name'                     => 'Shopify',
    'description'              => 'Sincronize seus produtos, clientes e pedidos atuais e futuros',

    'sync_text'                 => 'Sincronize este :type: :valor',
    'finished'                  => ':type sincronização concluída',
    'total'                     => 'Total :tipo contagem: :contar',
    'total_all'                 => 'Clientes totais: :clientes, Produtos totais: :produtos, Pedidos totais: :pedidos',

    'form' => [
        'url'                   => 'URL da Loja On-line',
        'url_placeholder'       => 'seu site',
        'access_token'          => 'Token de acesso',
        'api_key'               => 'Chave Api',
        'api_password'          => 'Senha API',
        'shared_secret'         => 'Segredo compartilhado',
        'product_category'      => 'Categoria de Produtos',
        'invoice_category'      => 'Categoria de Faturas',
        'sync'  => [
            'title'             => 'Obter dados atuais',
            'customer'          => 'Sincronizar Clientes',
            'product'           => 'Sincronizar Produtos',
            'order'             => 'Sincronizar Pedidos',
            'all'               => 'Sincronizar Tudo',
        ]
    ],

    'types' => [
        'customer'              => 'Cliente',
        'product'               => 'Produto',
        'order'                 => 'Pedido',
        'customers'             => 'Clientes',
        'products'              => 'Produtos',
        'orders'                => 'Pedidos',
    ],

    'success' => [
        'settings_saved'        => 'Configurações Salvas',
        'transactions_synced'   => 'Transações sincronizadas'
    ],

    'error' => [
        'nothing_to_sync'       => 'Nada para sincronizar',
        'no_settings'           => 'Por favor, salve as configurações antes.',
    ],
];
