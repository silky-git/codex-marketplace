<?php

return [

    'name'                     => 'Shopify',
    'description'              => 'Synchronisez vos produits, clients et commandes actuels et futurs',

    'sync_text'                 => 'Synchroniser ce :type: :value',
    'finished'                  => ':type synchronisation terminée',
    'total'                     => 'Total :type count: :count',
    'total_all'                 => 'Total des clients : :clients, Total des produits: :produits, Total des commandes: :orders',

    'form' => [
        'url'                   => 'Url',
        'access_token'          => 'Jeton D\'Accès',
        'api_key'               => 'Clé API',
        'api_password'          => 'Mot de passe API',
        'shared_secret'         => 'Shared Secret',
        'product_category'      => 'Catégorie de produits',
        'invoice_category'      => 'Catégorie de factures',
        'sync'  => [
            'title'             => 'Récupérer les données actuelles',
            'customer'          => 'Synchroniser les clients',
            'product'           => 'Synchroniser les produits',
            'order'             => 'Synchroniser les commandes',
            'all'               => 'Tout synchroniser',
        ]
    ],

    'types' => [
        'customer'              => 'Client',
        'product'               => 'Produit',
        'order'                 => 'Commande',
        'customers'             => 'Clients',
        'products'              => 'Produits',
        'orders'                => 'Commandes',
    ],

    'success' => [
        'settings_saved'        => 'Paramètre enregistré',
        'transactions_synced'   => 'Transactions synchronisées'
    ],

    'error' => [
        'nothing_to_sync'       => 'Rien à synchroniser',
        'no_settings'           => 'Veuillez d\'abord enregistrer les paramètres.',
    ],
];
