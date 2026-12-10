<?php

namespace Modules\Inventory\Traits;

use Modules\Inventory\Scopes\InventoryStrategyScope;

trait InventoryStrategyTrait
{
    /**
     * The "booting" method of the model.
     *
     * @return void
     */
    protected static function bootInventoryStrategyTrait()
    {
        static::addGlobalScope(new InventoryStrategyScope);
    }

}
