<?php

namespace App\Http\Resources\Common;

use Illuminate\Http\Resources\Json\JsonResource;

class ItemRedorderLevelViewResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $item=\App\Models\Common\Item::withoutGlobalScope('App\Scopes\Company')->where('id',$this['item_id'])->first();
        return [
            'id_s'=> $item->id,
            'item_quantity'=> $this->item_quantity,
            'reorder_level'=> $item->reorder_level,
        ];
    }
}
