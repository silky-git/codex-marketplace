<?php

namespace Modules\CostCenters\Imports;

use App\Abstracts\Import;
use Modules\DoubleEntry\Traits\Accounts;
use Modules\CostCenters\Models\CostCenter as Model;
use Modules\DoubleEntry\Http\Requests\Account as Request;
use Modules\CostCenters\Http\Requests\CostCenterRequest;

class CostCenters extends Import
{

    public function model(array $row)
    {
        return new Model($row);
    }

    public function map($row): array
    {
        $row["name." . app()->getLocale()] = $row["name"];
        $row["code"] = $row["code"];
        $row["description"] = $row["description"];
        $row["parent_id"] = $this->findImportedParentId($row["parent"]);
        $row["enabled"] = $row["enabled"];

        return parent::map($row);
    }

    public function rules(): array
    {
        return (new Request())->rules();
    }


    // find the parent id from the parent name and return it
    public function findImportedParentId($parent)
    {
        $parent = Model::where("name->en-GB", $parent)->first();
        if ($parent) {
            return $parent->id;
        }
        return 0;
    }
}
