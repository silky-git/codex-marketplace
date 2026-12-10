<?php

namespace Modules\Marketplace\Http\Controllers\Api;

use App\Abstracts\Http\ApiController;
use App\Models\Common\Item;
use Modules\Marketplace\Http\Resources\Api\V2\ItemsResource;
use Modules\Marketplace\Http\Resources\Category\CategoryCollection;
use Modules\Marketplace\Http\Resources\CategorySelectionResource;
use Modules\Marketplace\Models\MarketplaceCategory;

class SubcategoriesController extends ApiController
{
   public function __invoke($parentCategoryId) {
        $categories = MarketplaceCategory::ofParent($parentCategoryId)
        ->get();

        return CategorySelectionResource::collection($categories);
   }

    public function getRelatedItems($marketplace_category_id){
        $items=Item::enabled()->vendor()->where('marketplace_category_id',$marketplace_category_id)->take(8)->get();
        return ItemsResource::collection($items);
    }
}
