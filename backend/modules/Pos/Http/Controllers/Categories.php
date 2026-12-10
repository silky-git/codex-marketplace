<?php

namespace Modules\Pos\Http\Controllers;

use Carbon\Carbon;
use App\Traits\Modules;
use App\Models\Common\Item;
use App\Models\Setting\Category;
use Illuminate\Http\JsonResponse;
use App\Abstracts\Http\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Builder;
use Modules\Pos\Services\InventoryIntegration;
use Modules\Pos\Http\Resources\CategoryResource;
use Modules\Pos\Http\Resources\CategoriesResource;
use Modules\Pos\Http\Resources\CategoryCollection;

class Categories extends Controller
{
    use Modules;

    public function __construct()
    {
        // $this->middleware('permission:read-common-items')->only('index');
    }

    public function index()
    {
        $allCategory = new Category([
            "id" => "",
            "name" => trans("general.all_categories"),
            "image_url" => "https://silky_acc.test/modules/Pos/Resources/assets/img/item-placeholder.png",
            "children" => [],
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        $categories = Category::item()->with("sub_categories")->enabled()->getWithoutChildren()->prepend($allCategory);
        return CategoryResource::collection($categories);
    }
}
