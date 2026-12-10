<?php

namespace Modules\Pos\Http\Resources;

use PDO;
use Illuminate\Support\Str;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $data = $this->collection;

        return [
            'id' => $this->id,
            'name' => Str::limit($this->name,6),
            'image_url' => $this->image_url,
            "children" => $this->sub_categories,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
