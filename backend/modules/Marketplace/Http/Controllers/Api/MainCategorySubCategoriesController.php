<?php

namespace Modules\Marketplace\Http\Controllers\Api;

use App\Abstracts\Http\ApiController;
use Modules\Marketplace\Http\Resources\MainAndSubCategoryResource;
use Modules\Marketplace\Models\MarketplaceCategory;

class MainCategorySubCategoriesController extends ApiController
{
    public function __invoke()
    {
        $categories = MarketplaceCategory::parent()->with('children')->collect();

        return MainAndSubCategoryResource::collection($categories);
    }
}
