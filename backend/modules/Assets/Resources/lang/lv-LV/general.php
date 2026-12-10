<?php

return [

    'name'        => 'Aktīvi',
    'description' => 'Izsekojiet darbiniekiem piešķirtos līdzekļus, izmantojot lietotni Assets',

    'assets'     => 'Aktīvs|Aktīvi',
    'allotments' => 'Piešķīrums|Piešķīrumi',

    'asset' => [
        'categories' => [
            'device'   => 'Iekārta',
            'vehicle'  => 'Automašīna',
            'computer' => 'Dators',
        ],
    ],

    'no_records' => [
        'employee' => 'Jums nav aktīvu, ko piešķirt savam darbiniekam. Kad veidojat aktīvu, varat to piešķirt darbiniekam šeit.',
        'history' => 'Šis aktīvs vēl nav piešķirts nevienam darbiniekam. Piešķirot šo aktīvu šeit, varat izsekot vēsturei.'
    ],

    'empty' => [
        'assets' => 'Aktīvi ir uzņēmuma īpašumā esošie vērtību priekšmeti. Tie var būt fiziskas, materiālas preces, piemēram, transportlīdzekļi, nekustamais īpašums, datori, biroja mēbeles un citas iekārtas, vai nemateriāli priekšmeti, piemēram, intelektuālais īpašums.',
    ],

];
