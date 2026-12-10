<?php

namespace App\Http\Controllers\Kpi;

use App\Abstracts\Http\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Modules\Marketplace\Models\MarketplaceCategory;
use Illuminate\Support\Facades\Validator;
use MediaUploader;
use Plank\Mediable\Mediable;
use Illuminate\Support\Arr;
class MarketPlaceCategoryController extends Controller
{
    public function show($id)
    {
        $category = MarketplaceCategory::with('children')->find($id);

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Category not found'
            ], 404);
        }

        $category->image_url = $category->image
            ? route('image.get', ['path' => $category->image])
            : asset('images/default-category.png');

        $category->children->each(function ($child) {
            $child->image_url = $child->image
                ? route('image.get', ['path' => $child->image])
                : asset('images/default-category.png');
        });

        return response()->json([
            'success' => true,
            'data' => $category
        ]);
    }
    public function index(Request $request)
    {
        if ($request->filled('marketplace_category_id')) {
            $query = MarketplaceCategory::where('marketplace_category_id', $request->marketplace_category_id);
        } else {
            $query = MarketplaceCategory::parent();
        }
        $query->with('children');

        if ($request->has('is_featured')) {
            $query->where('is_featured', $request->boolean('is_featured'));
        }

        $categories = $query->get();

        $categories->each(function ($category) {
            $category->image_url = $category->image ? route('image.get', ['path' => $category->image]) : asset('images/default-category.png');

            $category->children->each(function ($child) {
                $child->image_url = $child->image ? route('image.get', ['path' => $child->image]) : asset('images/default-category.png');
            });
        });

        return response()->json([
            'success' => true,
            'data' => $categories
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'array'],
            'name.en-GB' => ['required', 'string'],
            'image' => ['required', 'image', 'max:2048'],
            'marketplace_category_id' => ['nullable', 'exists:marketplace_categories,id'],
            'is_featured' => ['nullable'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        // Upload image
        $media = \MediaUploader::fromSource($request->file('image'))
            ->toDirectory('marketplace/categories')
            ->toDisk('uploads')
            ->useFilename(now()->timestamp . '_' . uniqid())
            ->upload();

        // Prepare payload (same fields/logic as your version)
        $data = $request->only(['name', 'marketplace_category_id']);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['image'] = $media->getDiskPath();

        $category = MarketplaceCategory::create($data);

        $category->syncMedia($media, 'image');

        // Reload relation + append image_url (same behavior)
        $category->load('media');
        $category->image_url = route('image.get', ['path' => $data['image']]);

        return response()->json([
            'success' => true,
            'data'    => $category,
            'message' => 'Category created successfully',
        ]);
    }

    public function update(Request $request, $id)
    {
        $category = MarketplaceCategory::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|array',
            'name.en-GB' => 'sometimes|string',
            'image' => 'nullable|image|max:2048',
            'marketplace_category_id' => 'nullable|exists:marketplace_categories,id',
            'is_featured' => 'nullable'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $data = $request->only(['name', 'marketplace_category_id']);

        if ($request->hasFile('image')) {
            $media = \MediaUploader::fromSource($request->file('image'))
                ->toDirectory('marketplace/categories')
                ->toDisk('uploads')
                ->useFilename(now()->timestamp . '_' . uniqid())
                ->upload();

            $data['image'] = $media->getDiskPath();
            $category->syncMedia($media, 'image');
        }

        if ($request->has('is_featured')) {
            $data['is_featured'] = $request->boolean('is_featured');
        }

        $category->update($data);
                $category->load('media');
                $category->image_url = route('image.get', ['path' => $category->image]);

                return response()->json([
                    'success' => true,
                    'data' => $category,
                    'message' => 'Category updated successfully'
                ]);
     }

    public function destroy($id)
    {
        $category = MarketplaceCategory::with(['children'])->withCount('items')->findOrFail($id);

        if ($category->items_count > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to delete: This category has items assigned to it.'
            ], 422);
        }

        if ($category->children->count() > 0) {
            foreach ($category->children as $child) {
                if ($child->items()->count() > 0) {

                    $displayName = $child->name ?: "ID: " . $child->id;

                    return response()->json([
                        'success' => false,
                        'message' => "Unable to delete: The sub-category '{$displayName}' has items assigned to it."
                    ], 422);
                }
            }
        }

        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'Category deleted successfully'
        ]);
    }
}
