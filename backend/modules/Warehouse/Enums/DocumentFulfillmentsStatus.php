<?php

declare(strict_types=1);

namespace Modules\Warehouse\Enums;

enum DocumentFulfillmentsStatus: string
{
    case PENDING = 'pending';
    case READY_PICKING = 'ready_picking';
    case PICKING = 'picking';
    case READY_PACKING = 'ready_packing';
    case PACKING = 'packing';
    case READY_SHIPPING = 'ready_shipping';
    case SHIPPING = 'shipping';
    case FULFILLED = 'fulfilled';
    case CANCELED = 'canceled';


    /**
     * Get String for request status validation
     * @param Array $exclude - list cases to exclude from validation
     * @return String
     */
    public static function getStringForRequestValidation(array $exclude = []): string
    {
        $all_cases_array = collect(self::cases())->pluck('value')->all();

        if (!empty($exclude)) {
            foreach ($exclude as $exclude_value) {
                if (
                    in_array($exclude_value, $all_cases_array) &&
                    ($key = array_search($exclude_value, $all_cases_array)) !== false
                ) {
                    unset($all_cases_array[$key]);
                }
            }
        }

        return implode(',', $all_cases_array);
    }
}
