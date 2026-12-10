<?php

namespace Modules\Assets\Http\ViewComposers;

use Illuminate\Support\Collection;
use Illuminate\View\View;
use Modules\Assets\Models\Asset;
use Modules\Employees\Models\Employee;

class AddAssetsTab
{
    public function compose(View $view)
    {
        if (!user()->can('read-assets-assets')) {
            return;
        }

        $employee = $view->getData()['employee'];

        $assets = $this->getAssets($employee);

        $view->getFactory()->startPush(
            'assets_employee_content',
            view('assets::partials.employee.tab_content', compact('employee', 'assets'))
        );
    }

    private function getAssets(Employee $employee): Collection
    {
        return Asset::with(['category', 'latest_allotment'])
            ->whereHas('allotments', function ($query) use ($employee) {
                $query->where('employee_id', $employee->id);
            })
            ->get();
    }
}
