<?php

namespace Modules\Warehouse\Helpers;

/**
 * @method static static OptionOne()
 * @method static static OptionTwo()
 * @method static static OptionThree()
 */
final class BinLocation
{
    const ACTIVATION = [
        0 => 'In-Active',
        1 => 'Active',
    ];


    public static function getStatusClass($status): string
    {
        return match ((int) $status) {
            1 => 'bg-schemePrimary-green text-white',
            0 => 'bg-schemePrimary-red text-white',
            default => 'text-white bg-schemeTertiary-purple',
        };
    }
}


