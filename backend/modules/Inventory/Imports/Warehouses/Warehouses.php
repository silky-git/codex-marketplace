<?php

namespace Modules\Inventory\Imports\Warehouses;

use App\Abstracts\Import;
use Illuminate\Support\Facades\Log;
use Modules\Inventory\Models\Warehouse as Model;
use Modules\Inventory\Http\Requests\Warehouse as Request;

class Warehouses extends Import
{
    public function model(array $row)
    {
        //check if warehouse already existsby name 
        $warehouse = Model::withoutGlobalScopes(["users"])->name($row['name'])->first();
        if (!empty($warehouse)) {
            $warehouse->update($row);
            //check if user is already attached to warehouse
            if (!$warehouse->users->contains(auth()->user()->id)) {
                $warehouse->users()->attach([auth()->user()->id], ["warehouse_id" => $warehouse->id, 'company_id' => company_id()]);
            }
        } else {
            $warehouse = Model::create($row);
            $warehouse->users()->attach([auth()->user()->id], ["warehouse_id" => $warehouse->id, 'company_id' => company_id()]);
        }

        return $warehouse;
    }

    public function map($row): array
    {
        $row = parent::map($row);
        //map $rows with column needed
        $row = [
            'name'          => $row["name"],
            'email'         => $row["email"],
            'phone'         => $row["phone"],
            'address'       => $row["address"],
            'company_id'    => company_id(),
            'created_by'    =>  auth()->user()->id,
            'created_from'  =>  $this->getSourcePrefix() . 'import',
            'enabled'       => (int) $row["enabled"],
            "users"        => [auth()->user()->id],
        ];

        return $row;
    }

    public function rules(): array
    {
        return (new Request())->rules();
    }
}
