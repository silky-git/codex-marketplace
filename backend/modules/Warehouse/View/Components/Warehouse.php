<?php

namespace Modules\Warehouse\View\Components;

use App\Abstracts\View\Component;
use Modules\Inventory\Models\Warehouse as ModelsWarehouse;

class Warehouse extends Component
{
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|string
     */
    public function render()
    {
        return view('warehouse::components.warehouse', ['warehouses' => ModelsWarehouse::enabled()->pluck('name', 'id')]);
    }
}
