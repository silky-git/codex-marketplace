<?php

declare(strict_types=1);

namespace Modules\Warehouse\Enums;

enum FulfillmentItemStatus: string
{
    case UNPICKED = 'un_picked';
    case PARTIALLY_PICKED = 'partially_picked';
    case PICKED = 'picked';
    case ISSUE = 'issue';
    case PACKED = 'packed';
    case SHIPPED = 'shipped';
}
