<?php

return [

    'name'                     => 'Shopify',
    'description'              => 'Synchronisieren Sie Ihre aktuellen und zukünftigen Produkte, Kunden und Bestellungen',

    'sync_text'                 => 'Synchronisiere diesen :type: :value',
    'finished'                  => ':type synchronisation beendet',
    'total'                     => 'Gesamt :type: :count',
    'total_all'                 => 'Gesamt Kunden: :customers, Total Kategorien: :categories, Total Produkte: :products, Total Bestellungen: :orders
',

    'form' => [
        'url'                   => 'URL',
        'access_token'          => 'Zugriffstoken',
        'api_key'               => 'API-Key',
        'api_password'          => 'API-Passwort',
        'shared_secret'         => 'Shared Secret',
        'product_category'      => 'Produktkategorie',
        'invoice_category'      => 'Rechnungskategorie',
        'sync'  => [
            'title'             => 'Aktuelle Daten erhalten',
            'customer'          => 'Kunden synchronisieren',
            'product'           => 'Produkte synchronisieren',
            'order'             => 'Bestellungen synchronisieren',
            'all'               => 'Alle Daten synchronisieren',
        ]
    ],

    'types' => [
        'customer'              => 'Kunde',
        'product'               => 'Produkt',
        'order'                 => 'Bestellung',
        'customers'             => 'Kunden',
        'products'              => 'Produkte',
        'orders'                => 'Bestellungen',
    ],

    'success' => [
        'settings_saved'        => 'Einstellungen gespeichert',
        'transactions_synced'   => 'Transaktionen synchronisiert'
    ],

    'error' => [
        'nothing_to_sync'       => 'Keine Daten zu synchronisieren',
        'no_settings'           => 'Bitte speichern Sie zuerst die Einstellungen.',
    ],
];
