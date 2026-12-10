<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class ItemCategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $response = [
            'id'                    =>          $this->id,
            'name'                  =>          $this->name,
            'name_en'               =>          $this->getTranslation("name", "en-GB"),
            'name_ar'               =>          $this->getTranslation("name", "ar-SA"),
            'image_url'             =>          $this->img,
            'sub_category'          =>          $this->sub_categories,
        ];

        // if(!str_contains($request->url(), 'api/inventory/items')){
        //     $response['permissions'] = user_permissions()->where('name','LIKE', '%settings-categories%')->get();
        // }

        return $response;
    }
}
