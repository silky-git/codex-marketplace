<?php

namespace Modules\Marketplace\Http\Resources\Category;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Marketplace\Http\Resources\Items\MarketPlaceItemsResource;

class SubCategoryWithProduct extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        if ($this->image){
            $image=asset('/modules/Marketplace/Resources/assets/img/categories/'.$this->image);
        }else{
            $image=null;
        }
        return [
            'id'                      =>            $this->id,
            'image'                   =>            $image,
            'name'                    =>            $this->name,
            'products'                =>            MarketPlaceItemsResource::collection($this->items)
        ];
    }
}
