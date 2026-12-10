<?php

namespace Modules\Marketplace\Http\Resources\Category;

use Illuminate\Http\Resources\Json\JsonResource;

class MarketPlaceMainCategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
       $image = $this->image ? route('image.get', ['path' => $this->image]) : asset('images/default-category.png');
        return [
            'id'                      =>            $this->id,
            'image'                   =>            $image,
            'name'                    =>            $this->name,
            'children' => MarketPlaceMainCategoryResource::collection($this->whenLoaded('children')),
            'children_count'          =>            $this->children_count,
        ];
    }
}
