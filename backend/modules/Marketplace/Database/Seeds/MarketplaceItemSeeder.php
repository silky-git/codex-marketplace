<?php

namespace Modules\Marketplace\Database\Seeds;

use App\Traits\Uploads;
use App\Abstracts\Model;
use App\Models\Common\Item;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use App\Models\Common\Company;
use Modules\Marketplace\Models\MarketplaceCategory;

class MarketplaceItemSeeder extends Seeder
{
    use Uploads;
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $this->create();

        Model::reguard();
    }

    private function create() {
        $subCategories = MarketplaceCategory::whereNull('marketplace_category_id')->select('id')->get();

        $firstVendor = Company::where('type', 'vendor')->select('id')->first();

        if(blank($firstVendor)) {
            return;
        };


        $subCategories->each(function($category) use($firstVendor) {
            Item::factory()
            ->count(4)
            ->create([
                'marketplace_category_id' => $category->id,
                'category_id' => null,
                'type' => 'product',
                'company_id' => $firstVendor->id
            ])->each(function($item) use($firstVendor) {
                $media = $this->getRandomImage($firstVendor->id);
                $item->attachMedia($media, 'picture');
            });
        });
    }

    private function getRandomImage($vendorID) {
        $image = UploadedFile::fake()->image('item.jpg', 500, 300)->size(300);
        return $this->getMedia($image, 'items', $vendorID);
    }
}
