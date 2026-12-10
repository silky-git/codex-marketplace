<?php

namespace Modules\Marketplace\Http\Resources\Items;

use Illuminate\Http\Resources\Json\JsonResource;

class ItemGroupItemsProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return[
            'item_id'               =>                   $this->id,
            'name'                  =>                   $this->name,
            'price'                 =>                   $this->price ?? 0,
            'stock'                 =>                   $this->inventoryAllCompanies?->opening_stock_value ?? '',
        ];
    }
}
