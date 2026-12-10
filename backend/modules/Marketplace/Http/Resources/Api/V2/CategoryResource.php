<?php

namespace Modules\Marketplace\Http\Resources\Api\V2;

use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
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
        ];
    }
}
