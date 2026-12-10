<?php

return [

    'name'        => 'Recursos',
    'description' => 'Rastrear los activos dados a los empleados con la aplicación de activos',

    'assets'     => 'Recursos|Recursos',
    'allotments' => 'Asignación|Asignación',

    'asset' => [
        'categories' => [
            'device'   => 'Aparato|Aparato',
            'vehicle'  => 'Vehículo',
            'computer' => 'Ordenador',
        ],
    ],

    'empty' => [
        'assets' => 'Los activos son objetos de valor propiedad de una empresa. Pueden ser bienes físicos, tangibles, tales como vehículos, inmuebles, computadoras, muebles de oficina y otros accesorios, o artículos intangibles, como la propiedad intelectual.',
    ],

];
