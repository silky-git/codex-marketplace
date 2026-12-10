<?php

namespace Modules\Marketplace\Http\Resources\Api\V2;

use App\Models\Common\Media;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Marketplace\Models\WichList;

class ItemsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $locale = app()->getLocale();

        return [
            'id'                    =>                   $this->id,
            'name'                  =>                   $this->getTranslation('name', $locale),
            'description'           =>                   $this->description,
            'sale_price'            =>                   $this->sale_price ?? 0,
            'picture'               =>                   $this->getImg($this->id),
            'is_fav'                =>                   $this->getIsFav() ?? false,
            'is_featured'           =>                   (bool) $this->is_featured,
            'stock'                 =>                   $this->inventory()->allcompanies()->sum('opening_stock') ?? 0,
            'unit'                  =>                   trans('units.' . ($this->inventory()->allcompanies()->whereNotNull('unit')->orderBy('unit')->value('unit') ?? '')),
            'minimum_quantity'      =>                   $this->minimum_quantity ?? 1,
            'maximum_quantity'      =>                   $this->maximum_quantity ?? 200,
            'company_id'            =>                   $this->company_id,
            'type'                  =>                   $this->type,
            'category_name'         => $this->marketplacaCategory->parentCategory->name ?? $this->marketplacaCategory->name ?? '',
            'sub_category'     => [
                'id'   => $this->marketplace_category_id,
                'name' => $this->marketplacaCategory->name ?? 'Uncategorized',
            ],
            'images'                =>                   $this->images_urls ?? [],
        ];
    }

    public function getImg($id)
    {
        $mediable = \DB::table('mediables')->where('mediable_id', $id)->where('tag', 'picture')->first();

        $picture = Media::withoutGlobalScope('App\Scopes\Company')->find($mediable->media_id ?? 0);

        if (!empty($picture)) {
            return route("image.get", ["path" => $picture->getDiskPath()]);
        } else {
            return url('/modules/Pos/Resources/assets/img/item-placeholder.png');
        }
    }

    public function getIsFav()
    {
        $check = WichList::where('company_id', company_id())->where('item_id', $this->id)->first();
        if ($check) {
            return true;
        } else {
            return false;
        }
    }
}
