<?php

return [

    'name'        => 'Eiendeler',
    'description' => 'Spor eiendeler utlånt til ansatte med Assets app',

    'assets'     => 'Eiendel|Eiendeler',
    'allotments' => 'Tildeling|Tildelinger',

    'asset' => [
        'categories' => [
            'device'   => 'Enhet',
            'vehicle'  => 'Kjøretøy',
            'computer' => 'Datamaskin',
        ],
    ],

    'empty' => [
        'assets' => 'Eiendeler er eiendeler som eies av et selskap. De kan være fysiske, materielle varer, for eksempel kjøretøy, fast eiendom, datamaskiner, kontormøbler og andre inventarer, eller immaterielle gjenstander, for eksempel immaterielle eiendeler.',
    ],

];
