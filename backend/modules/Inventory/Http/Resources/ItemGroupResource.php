<?php

namespace Modules\Inventory\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Inventory\Models\Variant;
use Modules\Pos\Http\Resources\CategoryResource;

class ItemGroupResource extends JsonResource
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $variants = $this->variant_values->groupBy('variant_id')->map(function ($groupVariantValues, $variant_id) {
            $variants = [
                'id' => $variant_id,
                'name' => Variant::where('id', $variant_id)->first()->name
            ];
            $variants['values'] = $groupVariantValues->map(function ($groupVariantValue) {
                return [
                    'id' => $groupVariantValue->variantValue->id,
                    'name' => $groupVariantValue->variantValue->name,
                    'item_id' => $groupVariantValue->item_id
                ];
            });
            return $variants;
        });

        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'enabled' => $this->enabled,
            'is_item_group' => true,
            'category' => new CategoryResource($this->category),
            'items' => ProductsResource::collection($this->items)->resource,
            'variants' => $variants->all(),
            'sideItems' => SideItemsResource::collection($this->sideItems)->resource,
        ];
    }
}
