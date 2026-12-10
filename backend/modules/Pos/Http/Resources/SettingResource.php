<?php

namespace Modules\Pos\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SettingResource extends JsonResource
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
            "enable_soft_pos" => (boolean) $this["enable_soft_pos"] ?? 0,
            "negative_stock" => in_array((string) setting('inventory.negative_stock'),["true","1"],true)? true : false
        ];
    }
}
