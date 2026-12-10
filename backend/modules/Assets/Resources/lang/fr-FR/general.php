<?php

return [

    'name'        => 'Actifs',
    'description' => 'Suivre les actifs donnés aux employés avec l\'application Actifs',

    'assets'     => 'Actif|Actifs',
    'allotments' => 'Affectation|Affectations',

    'asset' => [
        'categories' => [
            'device'   => 'Appareil',
            'vehicle'  => 'Véhicule',
            'computer' => 'Ordinateur',
        ],
    ],

    'no_records' => [
        'employee' => 'Vous n\'avez pas d\'actifs à allouer à votre employé. Lorsque vous créez un actif, vous pouvez allouer les actifs à vos employés ici.',
        'history' => 'Cet actif n\'a pas encore été attribué par aucun employé. Lorsque vous attribuez cet actif, vous pouvez suivre l\'historique des actifs ici.'
    ],

    'empty' => [
        'assets' => 'Les actifs sont des éléments de valeur détenus par une entreprise. Ils peuvent être des biens physiques et corporels, tels que des véhicules, des biens immobiliers, des ordinateurs, des meubles de bureau et d\'autres accessoires fixes ou des objets incorporels tels que la propriété intellectuelle. L\'actif vous aide à gérer les actifs attribués aux employés.',
    ],

];
