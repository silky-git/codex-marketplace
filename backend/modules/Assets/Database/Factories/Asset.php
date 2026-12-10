<?php

namespace Modules\Assets\Database\Factories;

use App\Abstracts\Factory as AbstractFactory;
use App\Models\Document\Document;
use Modules\Assets\Models\Asset as Model;

class Asset extends AbstractFactory
{
    protected $model = Model::class;

    public function definition(): array
    {
//        if (!$bill_id = Document::bill()->inRandomOrder()->pluck('id')->first()) {
//            $bill_id = Document::factory()->bill()->create()->id;
//        }

        return [
            'company_id'    => $this->company->id,
            'name'          => $this->faker->name,
            'description'   => $this->faker->sentence,
            'category_id'   => $this->company->categories()->type('asset')->inRandomOrder()->pluck('id')->first(),
            'serial_number' => $this->faker->randomNumber(),
            'bill_id'       => Document::bill()->inRandomOrder()->pluck('id')->first(),
        ];
    }
}
