<?php

namespace Modules\Marketplace\Http\Resources\Api\V2;

use App\Models\Common\Item;
use App\Models\Common\Media;
use Illuminate\Http\Resources\Json\JsonResource;

class WichListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $item=Item::allCompanies()->find($this->item_id);

        return [
            'id'                    =>                   $item->id,
            'name'                  =>                   $item->name,
            'description'           =>                   $item->description,
            'sale_price'            =>                   $item->sale_price,
            'category_name'         =>                   $item->marketplacaCategory->name ?? '',
            'picture'               =>                   $this->getImg($item->id),
            'is_fav'                =>                   true,
            'stock'                 =>                   $item->inventory()->allcompanies()->sum('opening_stock') ?? 0,
        ];
    }

    public function getImg($id){
        $mediable=\DB::table('mediables')->where('mediable_id',$id)->where('tag','picture')->first();

        $picture = Media::withoutGlobalScope('App\Scopes\Company')->find($mediable->media_id ?? 0);

        if (!empty($picture)) {
            return route("image.get", ["path" => $picture->getDiskPath()]);
        } else {
            return url('/modules/Pos/Resources/assets/img/item-placeholder.png');
        }
    }
}
