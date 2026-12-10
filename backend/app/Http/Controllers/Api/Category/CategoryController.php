<?php

namespace App\Http\Controllers\Api\Category;

use App\Traits\Categories;
use App\Models\Setting\Category;
use App\Jobs\Setting\CreateCategory;
use App\Jobs\Setting\UpdateCategory;
use App\Abstracts\Http\ApiController;
use App\Http\Resources\Api\ItemCategoryResource;
use App\Http\Requests\Setting\Category as Request;

class CategoryController extends ApiController
{
    use Categories;

    /**
     * Display a listing of the resource.
     *
     * @return ResponseBuilder
     */
    public function index()
    {
        $query = Category::item()->enabled()->with('sub_categories');
        if (request()->has('search')) {
            $query->withSubcategory();
        }

        if (request()->has('all')) {
            $categories = $query->get();
        } else {
            $categories = $query->paginate();
        }

        return $this->respond(ItemCategoryResource::collection($categories)->resource, __("Successfully retrieved data!"));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  Request  $request
     *
     * @return ResponseBuilder
     */
    public function store(Request $request)
    {

        $response = $this->ajaxDispatch(new CreateCategory($request));

        if ($response['success']) {
            $message = trans('messages.success.added', ['type' => trans_choice('general.categories', 1)]);
            $response["message"] = $message;

            return $this->respond($response);
        }

        return $this->respondWithError($response, 500);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  Int $id
     * @param  Request $request
     *
     * @return ResponseBuilder
     */
    public function update(Request $request, $id)
    {
        $category = $this->getCategoryWithoutChildren($id);
        $response = $this->ajaxDispatch(new UpdateCategory($category, $request));

        if ($response['success']) {
            $message = trans('messages.success.updated', ['type' => $category->name]);
            $response["message"] = $message;

            return $this->respond($response);
        }

        return $this->respondWithError($response, 500);
    }
}
