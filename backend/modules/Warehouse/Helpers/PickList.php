<?php

namespace Modules\Warehouse\Helpers;

/**
 * @method static static OptionOne()
 * @method static static OptionTwo()
 * @method static static OptionThree()
 */
final class PickList
{
    const TYPE =  [
        // 'reservation' =>'Reservation',
        // 'check_list' =>'Check List',
        'sale_order' =>'Sale Order',
    ];
    const STATUS =  [
        'open' =>'Open',
        'closed' =>'Closed',
    ];
}
