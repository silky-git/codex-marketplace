<?php

namespace Database\Seeds;

use App\Abstracts\Model;
use App\Jobs\Setting\CreateCategory;
use App\Traits\Jobs;
use Illuminate\Database\Seeder;

class Categories extends Seeder
{
    use Jobs;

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

    private function create()
    {
        $company_id = $this->command->argument('company');
        company($company_id)->makeCurrent();

        $rows = [
            [
                'company_id' => $company_id,
                'name' => [
                    "ar-SA" => trans_choice('general.transfers', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('general.transfers', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('general.transfers', 1, [], "ko-KR"),
                ],
                'type' => 'other',
                'color' => '#3c3f72',
                'enabled' => '1',
            ],
            [
                'company_id' => $company_id,
                'name' => [
                    "ar-SA" => trans_choice('demo.categories.deposit', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('demo.categories.deposit', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('demo.categories.deposit', 1, [], "ko-KR"),
                ],
                'type' => 'income',
                'color' => '#efad32',
                'enabled' => '1',
            ],
            [
                'company_id' => $company_id,
                'name' => [
                    "ar-SA" => trans_choice('demo.categories.sales', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('demo.categories.sales', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('demo.categories.sales', 1, [], "ko-KR"),
                ],
                'type' => 'income',
                'color' => '#6da252',
                'enabled' => '1',
            ],
            [
                'company_id' => $company_id,
                'name' => [
                    "ar-SA" => trans_choice('general.others', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('general.others', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('general.others', 1, [], "ko-KR"),
                ],
                'type' => 'expense',
                'color' => '#e5e5e5',
                'enabled' => '1',
            ],
            [
                'company_id' => $company_id,
                'name' => [
                    "ar-SA" => trans_choice('general.general', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('general.general', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('general.general', 1, [], "ko-KR"),
                ],
                'type' => 'item',
                'color' => '#328aef',
                'enabled' => '1',
            ],
        ];

        $income_category_id = $expense_category_id = 0;

        foreach ($rows as $row) {
            $row['created_from'] = 'core::seed';

            $category = $this->dispatch(new CreateCategory($row));

            switch ($category->type) {
                case 'income':
                    if (empty($income_category_id)) {
                        $income_category_id = $category->id;
                    }

                    break;
                case 'expense':
                    if (empty($expense_category_id)) {
                        $expense_category_id = $category->id;
                    }

                    break;
            }
        }

        setting()->set('default.income_category', $income_category_id);
        setting()->set('default.expense_category', $expense_category_id);
        setting()->save();
    }
}
