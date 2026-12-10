<?php

namespace App\Traits;

use App\Scopes\Operator as OperatorScope;

trait Operator
{
    /**
     * The "booting" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        static::addGlobalScope(new OperatorScope);
    }

}
