<?php

namespace Database\Seeds;

use App\Abstracts\Model;
use App\Jobs\Setting\CreateCurrency;
use App\Traits\Jobs;
use Illuminate\Database\Seeder;
use App\Models\Setting\Currency as CurrencyModel;

class Currencies extends Seeder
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

        $rows = [
            [
                'company_id' => $company_id,
                'name' => [
                    'ar-SA' => trans('demo.currencies.sar', [], 'ar-SA'),
                    'en-GB' => trans('demo.currencies.sar', [], 'en-GB'),
                    'ko-KR' => trans('demo.currencies.sar', [], 'ko-KR'),
                ],
                'code' => 'SAR',
                'rate' => '1.00',
                'enabled' => '1',
                'precision' => config('money.SAR.precision'),
                'symbol' => [
                    "ar-SA" => "元",
                    "en-GB" => "元",
                    "ko-KR" => "元",
                ],
                'symbol_first' => config('money.SAR.symbol_first'),
                'decimal_mark' => config('money.SAR.decimal_mark'),
                'thousands_separator' => config('money.SAR.thousands_separator'),
            ],
            [
                'company_id' => $company_id,
                'name' => [
                    'ar-SA' => trans('demo.currencies.usd', [], 'ar-SA'),
                    'en-GB' => trans('demo.currencies.usd', [], 'en-GB'),
                    'ko-KR' => trans('demo.currencies.usd', [], 'ko-KR'),
                ],
                'code' => 'USD',
                'rate' => '0.27',
                'enabled' => '1',
                'precision' => config('money.USD.precision'),
                'symbol' => [
                    "ar-SA" => config('money.USD.symbol'),
                    "en-GB" => config('money.USD.symbol'),
                    "ko-KR" => config('money.USD.symbol'),
                ],
                'symbol_first' => config('money.USD.symbol_first'),
                'decimal_mark' => config('money.USD.decimal_mark'),
                'thousands_separator' => config('money.USD.thousands_separator'),
            ],
        ];

        foreach ($rows as $row) {
            $row['created_from'] = 'core::seed';

            $this->dispatch(new CreateCurrency($row));
        }

        // Add the default currency to the company settings
        setting()->set('default.currency_code', CurrencyModel::where('company_id', $company_id)->first()->code);
        setting()->save();

    }
}
