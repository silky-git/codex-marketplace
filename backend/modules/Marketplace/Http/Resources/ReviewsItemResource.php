<?php

namespace Modules\Marketplace\Http\Resources;

use App\Models\Auth\User;
use Illuminate\Http\Resources\Json\JsonResource;

class ReviewsItemResource extends JsonResource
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
            'id'         =>  $this->id,
            'rate'       =>  $this->rate ?? 0,
            'review'     =>  $this->review ?? '',
            'user_name'  =>  $this->getUser()->name ?? '',
            'user_avatar'=>  $this->getUser()->image_url ?? '',
        ];
    }

    public function getUser(){
      return $user=User::find($this->customer_id);
    }
}
