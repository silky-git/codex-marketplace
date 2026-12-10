<?php

declare(strict_types=1);

namespace Modules\Warehouse\Enums;

enum FulfillmentDeliveryTypes: string
{
    case COURIER = 'courier';
    case PICKUP = 'pickup';
    case DELIVERY = 'delivery';
}
