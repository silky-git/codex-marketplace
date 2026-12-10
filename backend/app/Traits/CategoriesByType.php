<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait CategoriesByType
{
    public static function bootCategoriesByType()
    {
        if (in_array(request()->segment(3), ["item", "categories"])) {
            if ($type = self::OF_SPECIFIC_TYPE()) {
                static::addGlobalScope('ofSpecificType', function (Builder $builder) use ($type) {
                    $builder->type($type);
                });

                static::creating(function ($model) use ($type) {
                    $model->type = $type;
                });
            }
        }
    }

    public static function OF_SPECIFIC_TYPE()
    {
        if (($type = request()->segment(2)) !== 'settings') {
            return;
        }
        if (($type = request()->segment(3)) == 'categories') {
            return;
        }
        if (($type = request()->segment(3)) == 'transaction') {
            return;
        }
        return $type;
    }
}
