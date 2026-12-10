<?php

declare(strict_types=1);

namespace Modules\Warehouse\Enums;

enum FulfillmentTimelines: string
{
    case ASSIGNED = 'assigned';
    case CREATED = 'created';
    case CLOSED = 'closed';
    case START_PICKING = 'start_picking';
    case END_PICKING = 'end_picking';
    case START_PACKING = 'start_packing';
    case END_PACKING = 'end_packing';
    case START_SHIPPING = 'start_shipping';
    case END_SHIPPING = 'end_shipping';
}
