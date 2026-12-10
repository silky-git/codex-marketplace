<?php

namespace Modules\Inventory\Http\Controllers\Api;

use App\Abstracts\Http\ApiController;
use App\Models\Setting\Tax;

class TaxController extends ApiController
{
    # Depreciated refer to app/http/controllers/api/Settings/TaxController.php
    public function __invoke()
    {
        $taxes = Tax::collect();
        return $this->respond($taxes, __("Successfully retrieved data!"));

    }

}
