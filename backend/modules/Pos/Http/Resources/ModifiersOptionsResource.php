<?php

namespace Modules\Pos\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ModifiersOptionsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        if($this->modifier->type=="counter"){
            return [
                'id'                =>              $this->id,
                'name'              =>              $this->name,
                'price'             =>              $this->price,
                'quantity'          =>              $this->quantity,
                'defulat_quantity'  =>              $this->quantity,
                'is_default'        =>              $this->default,
                'limit'             =>              $this->limit,
            ];
        }else{
            return [
                'id'                =>              $this->id,
                'name'              =>              $this->name,
                'price'             =>              $this->price,
                'is_default'        =>              $this->default,
            ];
        }

    }
}
