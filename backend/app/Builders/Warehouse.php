<?php

namespace App\Builders;

use App\Builders\TranslationBuilder;
use GeneaLabs\LaravelModelCaching\Traits\Cachable;

class Warehouse extends TranslationBuilder
{
    use Cachable;

    /**
     * Execute the query as a "select" statement.
     *
     * @param  array|string  $columns
     * @return \Illuminate\Support\Collection
     */
    public function get($columns = ['*'])
    {
        // $collection = parent::get($columns);

        // return $collection->withChildren('sub_warehouses', function ($list, $parent, $relation, $level, $addChildren) {
        //     $parent->load($relation);
        //     $parent->level = $level;

        //     $list->push($parent);

        //     if ($parent->$relation->count() == 0) {
        //         return;
        //     }
            
        //     foreach ($parent->$relation as $item) {
        //             $addChildren($list, $item, $relation, $level + 1, $addChildren);
                
        //     }
        // });
    }
    

}
