<?php

declare(strict_types=1);

namespace Modules\Warehouse\Enums;

enum FulfillmentPackUom: string
{
    case BAG = 'bag';
    case BOX = 'box';
}
