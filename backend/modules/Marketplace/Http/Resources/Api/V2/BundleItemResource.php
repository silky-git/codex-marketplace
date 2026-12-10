<?php

namespace Modules\Marketplace\Http\Resources\Api\V2;

use Illuminate\Http\Resources\Json\JsonResource;

class BundleItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {

        return [
            'id'                =>  $this->id,
            'name'              =>  $this->name,
            'description'       =>  $this->description,
            'price'             =>  $this->price,
            'items'             =>  ItemsResource::collection($this->items()->allcompanies()->get())
        ];
    }
}
