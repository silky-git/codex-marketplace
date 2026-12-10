<?php

namespace Modules\Assets\Database\Seeds;

use App\Abstracts\Model;
use App\Models\Setting\Category;
use Illuminate\Database\Seeder;

class Categories extends Seeder
{
    public function run()
    {
        Model::unguard();

        $this->create();

        Model::reguard();
    }

    private function create()
    {
        $company_id = $this->command->argument('company');

        $categories = [
            [
                'company_id' => $company_id,
                'name'       => trans('assets::general.asset.categories.device'),
                'type'       => 'asset',
                'color'      => '#3b9b91',
                'enabled'    => '1',
            ],
            [
                'company_id' => $company_id,
                'name'       => trans('assets::general.asset.categories.vehicle'),
                'type'       => 'asset',
                'color'      => '#0374a0',
                'enabled'    => '1',
            ],
            [
                'company_id' => $company_id,
                'name'       => trans('assets::general.asset.categories.computer'),
                'type'       => 'asset',
                'color'      => '#4f0d36',
                'enabled'    => '1',
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate($category);
        }
    }
}
