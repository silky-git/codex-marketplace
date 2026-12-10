<?php

namespace Modules\Inventory\Scopes;

use App\Traits\Scopes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class InventoryStrategyScope implements Scope
{
    use Scopes;

    /**
     * Apply the scope to a given Eloquent query builder.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $builder
     * @param  \Illuminate\Database\Eloquent\Model  $model
     * @return void
     */
    public function apply(Builder $builder, Model $model)
    {
        $strategy = setting('inventory.inventory_strategy'); // can be ['expire_date','production_date','expire_date']
        $strategyType = setting('inventory.inventory_strategy_type'); // can be ['ASC' , 'DESC']
        
        if (isset($strategy) && $strategy != false && isset($strategyType)  && $strategyType != false) {
            $builder->orderBy($strategy, $strategyType); // Apply sorting based on the strategy and strategy type
        }
    }
}
