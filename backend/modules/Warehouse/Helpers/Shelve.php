<?php

namespace Modules\Warehouse\Helpers;

/**
 * @method static static OptionOne()
 * @method static static OptionTwo()
 * @method static static OptionThree()
 */
final class Shelve
{
    const STATUS =  [
        'e' =>'Empty',
        'f' =>'Full'
    ];

    public static function getStatusClass($status): string
    {
        return match ($status) {
            'e' => 'bg-schemeSecondary-yellow text-white',
            'f'=> 'bg-schemePrimary-blue text-white',
            default => 'text-white bg-schemeTertiary-purple',
        };
    }
}
