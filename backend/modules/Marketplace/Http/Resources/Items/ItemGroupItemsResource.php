<?php

namespace Modules\Marketplace\Http\Resources\Items;

use Illuminate\Http\Resources\Json\JsonResource;

class ItemGroupItemsResource extends JsonResource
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
            'variant' => new ItemGroupItemsProductResource($this->itemAllCompines)
        ];
    }
}
