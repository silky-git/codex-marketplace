<?php

return [

    'name'                     => 'Shopify',
    'description'              => 'Sincronizza i tuoi prodotti, clienti e ordini attuali e futuri',

    'sync_text'                 => 'Sincronizza questo :type: :valore',
    'finished'                  => ':type sincronizzazione terminata',
    'total'                     => 'Totale :type count: :count',
    'total_all'                 => 'Totale clienti: :clienti, Prodotti Totali: :products, Ordini totali: :ordini',

    'form' => [
        'url'                   => 'Url',
        'access_token'          => 'Token di accesso',
        'api_key'               => 'Chiave Api',
        'api_password'          => 'Password Api',
        'shared_secret'         => 'Segreto condiviso',
        'product_category'      => 'Categoria prodotti',
        'invoice_category'      => 'Categoria Fatture',
        'sync'  => [
            'title'             => 'Ottieni Dati Attuali',
            'customer'          => 'Sincronizza Clienti',
            'product'           => 'Sincronizza Prodotti',
            'order'             => 'Sincronizza Ordini',
            'all'               => 'Sincronizza Tutto',
        ]
    ],

    'types' => [
        'customer'              => 'Cliente',
        'product'               => 'Prodotto',
        'order'                 => 'Ordine',
        'customers'             => 'Clienti',
        'products'              => 'Prodotti',
        'orders'                => 'Ordini',
    ],

    'success' => [
        'settings_saved'        => 'Impostazione salvata',
        'transactions_synced'   => 'Transazioni sincronizzate'
    ],

    'error' => [
        'nothing_to_sync'       => 'Niente da sincronizzare',
        'no_settings'           => 'Per favore, salva le impostazioni prima.',
    ],
];
