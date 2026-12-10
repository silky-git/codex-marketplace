<?php

namespace App\Http\Resources\Common;

use Illuminate\Http\Resources\Json\JsonResource;

class Plan extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'features' => json_decode($this->features, true),
            'enabled' => $this->enabled,
            'duration' => $this->duration,
            'price' => $this->price,
            'is_trial' => $this->is_trial,
        ];
    }
}
