<?php

namespace Modules\Inventory\Imports\Items\Sheets;

use App\Abstracts\Import;
use App\Http\Requests\Common\Item as Request;
use App\Models\Common\Item as Model;
use MediaUploader;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Items extends Import
{
    public function model(array $row)
    {
        set_time_limit(0);

        $actualUrl = $row['image_url'] ?? null;
        unset($row['image_url']);

        $item = new Model($row);
        $item->enabled = 2;
        $item->created_from = 'vendor:hub';
        $item->marketplace_category_id = $row['marketplace_category_id'] ?? null;
        $item->save();

        if (!empty($actualUrl)) {
            $this->downloadAndAttachImage($item, $actualUrl);
        }

        return $item;
    }

    public function map($row): array
    {
        $row = parent::map($row);

        $row['name'] = [
            'en-GB' => $row['name'] ?? '',
            'ar-SA' => $row['name_ar'] ?? '',
        ];

        $row['short_description'] = [
            'en-GB' => $row['short_description'] ?? '',
            'ar-SA' => $row['short_description_ar'] ?? '',
        ];

        $row['description'] = [
            'en-GB' => $row['long_description'] ?? '',
            'ar-SA' => $row['long_description_ar'] ?? '',
        ];

        $row['is_made_in_saudi'] = (strtolower($row['saudi_made'] ?? '') == 'true' || $row['saudi_made'] == 1) ? 1 : 0;

        $row['category_id'] = $this->getCategoryId($row, 'item');

        $parentName = $row['marketplace_parent_category'] ?? null;
        $row['parent_category_id'] = $this->getParentMarketplaceCateId($parentName);

        $subName = $row['marketplace_sub_category'] ?? null;
        $row['marketplace_category_id'] = $this->getSubCategoryMarketplaceCateId($subName, $row['parent_category_id']);

        unset(
            $row['name_ar'],
            $row['short_description_ar'],
            $row['long_description'],
            $row['long_description_ar'],
            $row['saudi_made']
        );

        return $row;
    }

    private function getParentMarketplaceCateId($name)
    {
        if (empty($name)) {
            return null;
        }

        $name = trim($name);

        $category = DB::table('marketplace_categories')
            ->where('name', 'LIKE', '%' . $name . '%')
            ->whereNull('marketplace_category_id')
            ->first();

        if ($category) {
            return $category->id;
        }

        return DB::table('marketplace_categories')->insertGetId([
             'name' => json_encode([
        'en-GB' => $name,
        'ar-SA' => $name,
        'ko-KR' => $name,
    ], JSON_UNESCAPED_UNICODE),
            'marketplace_category_id' => null,
            'image' => $name . ".png",
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function getSubCategoryMarketplaceCateId($name, $parentId)
    {
        if (empty($name) || empty($parentId)) {
            return null;
        }

        $name = trim($name);

        $category = DB::table('marketplace_categories')
            ->where('name', 'LIKE', '%' . $name . '%')
            ->where('marketplace_category_id', $parentId)
            ->first();

        if ($category) {
            return $category->id;
        }

        return DB::table('marketplace_categories')->insertGetId([
             'name' => json_encode([
        'en-GB' => $name,
        'ar-SA' => $name,
        'ko-KR' => $name,
    ], JSON_UNESCAPED_UNICODE),
            'marketplace_category_id' => $parentId,
            'image' => $name . ".png",
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function rules(): array
    {
        $rules = (new Request())->rules();

        unset($rules['sku']);
        unset($rules['parent_category_id']);
        unset($rules['marketplace_category_id']);

        if (isset($rules['category_id'])) {
            unset($rules['category_id']);
        }

        $rules['image_url'] = 'nullable|url';

        return $rules;
    }

    protected function downloadAndAttachImage($model, $url)
    {
        $tempPath = storage_path('app/temp_' . $model->id);

        try {
            $response = Http::withHeaders([
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/120.0.0.0 Safari/537.36',
                'Referer' => 'https://marketplace.indeal.sa/',
            ])->withOptions([
                'verify' => false,
                'timeout' => 90
            ])->get($url);

            $size = strlen($response->body());

            if ($response->successful() && $size > 5000) {
                file_put_contents($tempPath, $response->body());

                $companyId = $model->company_id ?? '1';
                $dynamicPath = date('Y/m/d') . '/' . $companyId . '/items';

                $media = MediaUploader::fromSource($tempPath)
                    ->toDirectory($dynamicPath)
                    ->useFilename(pathinfo(basename($url), PATHINFO_FILENAME))
                    ->upload();

                    $media->company_id = $companyId;
                    $media->save();
                $model->attachMedia($media, 'picture');
            }
        } catch (\Exception $e) {
            Log::error($e->getMessage());
        } finally {
            if (file_exists($tempPath)) {
                unlink($tempPath);
            }
        }
    }
}
