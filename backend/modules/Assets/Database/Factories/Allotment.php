<?php

namespace Modules\Assets\Database\Factories;

use App\Abstracts\Factory as AbstractFactory;
use App\Utilities\Date;
use Modules\Assets\Models\Allotment as Model;
use Modules\Assets\Models\Asset;
use Modules\Employees\Models\Employee;

class Allotment extends AbstractFactory
{
    protected $model = Model::class;

    public function definition(): array
    {
        $asset = Asset::inRandomOrder()->first();
        if (!$asset) {
            $asset = Asset::factory()->create();
        }

        $employee = Employee::enabled()->inRandomOrder()->first();
        if (!$employee) {
            $employee = Employee::factory()->create();
        }

        $given_date = $this->faker->dateTimeBetween(now()->startOfYear(), now()->endOfYear())->format('Y-m-d');
        $return_date = Date::parse($given_date)->addDays($this->faker->randomNumber(3))->format('Y-m-d');

        return [
            'company_id'    => $this->company->id,
            'asset_id'      => $asset->id,
            'employee_id'   => $employee->id,
            'employee_name' => $employee->contact ? $employee->contact->name : '',
            'given_date'    => $given_date,
            'return_date'   => $return_date,
        ];
    }
}
