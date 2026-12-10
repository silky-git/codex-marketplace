<?php

namespace Modules\Marketplace\Http\Resources\Items;

use App\Models\Common\Media;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class SingleItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        if (isset($this->itemsAllCompines)){
            $variants=ItemGroupItemsResource::collection($this->itemsAllCompines);
        }else{
            $variants=[];
        }

        return [
            'id'                    =>                   $this->id,
            'name'                  =>                   $this->name,
            'description'           =>                   $this->description,
            'picture'               =>                   $this->getImg($this->id),
            'vendor_id'             =>                   $this->company->id ?? 0,
            'vendor_name'           =>                   $this->company->name ?? '',
            'category_id'           =>                   $this->marketplacaCategory->id ?? 0,
            'category_name'         =>                   $this->marketplacaCategory->name ?? '',
            'price'                 =>                   $this->price ?? 0,
            'stock'                 =>                   $this->inventoryAllCompanies?->opening_stock_value ?? '',
            'discount'              =>                   '',
            'tax_data'              =>                   $this->mtaxesData,
            'variants'              =>                   $variants
        ];
    }

    public function getImg($id){
        $mediable=\DB::table('mediables')->where('mediable_id',$id)->where('tag','picture')->first();

        $picture = Media::withoutGlobalScope('App\Scopes\Company')->find( $mediable->media_id ?? 0);

        if (!empty($picture)) {
            return route("image.get", ["path" => $picture->getDiskPath()]);
        } else {
            return url('/modules/Pos/Resources/assets/img/item-placeholder.png');
        }
    }
}
