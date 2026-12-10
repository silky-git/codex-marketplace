<?php

return [

    'name'        => 'Aset',
    'description' => 'Lacak aset yang diberikan ke karyawan dengan aplikasi Asset',

    'assets'     => 'Aset|Aset',
    'allotments' => 'Pembagian|Pembagian',

    'asset' => [
        'categories' => [
            'device'   => 'Perangkat',
            'vehicle'  => 'Kendaraan',
            'computer' => 'Komputer',
        ],
    ],

    'empty' => [
        'assets' => 'Aset adalah item bernilai yang dimiliki oleh perusahaan. Mereka bisa menjadi barang-barang berfisik dan berwujud, seperti kendaraan, real estat, komputer, perabotan kantor, dan perlengkapan lain, atau barang-barang tidak berwujud, seperti kekayaan intelektual.',
    ],

];
