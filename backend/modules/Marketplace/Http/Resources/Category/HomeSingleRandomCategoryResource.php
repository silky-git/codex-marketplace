<?php

namespace Modules\Marketplace\Http\Resources\Category;

use App\Models\Common\Item;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Marketplace\Http\Resources\CategoryResource;
use Modules\Marketplace\Http\Resources\Items\MarketPlaceItemsResource;

class HomeSingleRandomCategoryResource extends JsonResource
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
        $product=Item::allCompanies()->vendor()->whereHas('marketplacaCategory',function ($q){
            return $q->where('marketplace_category_id',$this->id);
        })->get();
        return [
            'id'                      =>            $this->id,
            'image'                   =>           $image,
            'name'                    =>            $this->name,
            'sub_categories'          =>             SubCategoryWithProduct::collection($this->children),
            'products'                =>            MarketPlaceItemsResource::collection($product)
        ];
    }
}
