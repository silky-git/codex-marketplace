<?php

namespace App\Http\Resources\Common;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Common\Plan as PlanResource;

class CompanySubscription extends JsonResource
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
            'company_id' => $this->company_id,
            'plan_id' => $this->plan_id,
            'plan_name' => optional($this->plan)->name,
            'price' => optional($this->plan)->price,
            'is_trial' => optional($this->plan)->is_trial,
            'features' => json_decode($this->features, true),
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'enabled' => $this->enabled,
            'is_valid' => $this->is_valid,
        ];
    }
}
