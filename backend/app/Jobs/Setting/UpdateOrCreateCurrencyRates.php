<?php

namespace App\Jobs\Setting;

use App\Abstracts\Job;
use App\Interfaces\Job\HasOwner;
use App\Interfaces\Job\HasSource;
use App\Interfaces\Job\ShouldCreate;
use App\Models\CurrencyRates;
use App\Models\Setting\Currency;

class UpdateOrCreateCurrencyRates extends Job implements HasOwner, HasSource, ShouldCreate
{
    public function handle(): CurrencyRates
    {
        \DB::transaction(function () {

            $otherCurrencyRates = $this->request->otherCurrencyRates;

            if (!empty($otherCurrencyRates)) {

                foreach ($otherCurrencyRates as $code => $rate) {

                    $currency = Currency::where('code', $code)->first();
                    if ($currency) {
                        $currency->rate = round($rate, 2);
                        $currency->save();
                    }

                    $this->model = CurrencyRates::updateOrCreate([
                        "company_id" => company_id(),
                        "code" => $code
                    ], [
                        "code" => $code,
                        'rate' => round($rate, 2)
                    ]);
                }
            }
        });

        return $this->model;
    }
}
