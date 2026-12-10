<?php

namespace Modules\Marketplace\Http\Controllers\Api;

use App\Abstracts\Http\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Marketplace\Http\Resources\Category\HomeSingleRandomCategoriesResource;
use Modules\Marketplace\Http\Resources\Category\HomeSingleRandomCategoryResource;
use Modules\Marketplace\Http\Resources\Category\MarketPlaceMainCategoryResource;
use Modules\Marketplace\Models\MarketplaceCategory;

class CategoryController extends Controller
{
    public function __invoke(Request $request)
    {
        $query = MarketplaceCategory::parent()
        ->whereRaw("JSON_VALID(name)")
        ->where('name->en-GB', '!=', 'N/A')
        ->where('name->en-GB', '!=', '')
        ->whereNotNull('name->en-GB')

        ->withCount(['children' => function($q) {
            $q->whereRaw("JSON_VALID(name)")
            ->where('name->en-GB', '!=', 'N/A')
            ->where('name->en-GB', '!=', '')
            ->whereNotNull('name->en-GB');
            }])

        ->with(['children' => function($q) {
            $q->whereRaw("JSON_VALID(name)")
            ->where('name->en-GB', '!=', 'N/A')
              ->where('name->en-GB', '!=', '')
              ->whereNotNull('name->en-GB');
        }]);

        if ($request->has('is_featured')) {
            $query->where('is_featured', $request->boolean('is_featured'));
        }

        $data = $query->get();

        return MarketPlaceMainCategoryResource::collection($data);
    }

     public function randomCategoryProducts(){
         $data=MarketplaceCategory::parent()->inRandomOrder()->first();
         return new HomeSingleRandomCategoryResource($data);
     }

    public function randomCategoriesProducts(){
        $data=MarketplaceCategory::parent()->inRandomOrder()->collect();
        return  HomeSingleRandomCategoriesResource::collection($data);
    }

    public function singleCategory($id){
        $data=MarketplaceCategory::find($id);
        return new HomeSingleRandomCategoryResource($data);
    }
}
