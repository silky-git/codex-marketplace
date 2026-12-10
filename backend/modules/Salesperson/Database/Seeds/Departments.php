<?php

namespace Modules\Salesperson\Database\Seeds;

use App\Abstracts\Model;
use App\Traits\Jobs;
use Illuminate\Database\Seeder;
use Modules\Employees\Jobs\Department\CreateDepartment;

class Departments extends Seeder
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
        $this->createDepartment();
        Model::reguard();
    }

    private function createDepartment()
    {
        $data = [
            'company_id' => company_id(),
            'name' => trans('salesperson::general.name'),
            'enabled' => true,
        ];

        $department = $this->dispatch(new CreateDepartment($data));

        setting()->set('salesperson.default_position', $department->id);

        setting()->save();
    }
}
