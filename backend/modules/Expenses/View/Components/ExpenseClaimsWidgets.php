<?php

namespace Modules\Expenses\View\Components;

use App\Models\Common\Widget;
use App\Utilities\Widgets;
use Illuminate\View\Component;

class ExpenseClaimsWidgets extends Component
{
    public function render()
    {
        $dashboard = user()->dashboards()->where([
            'company_id' => company_id(),
            'name'       => trans('employees::general.hr'),
            'enabled'    => 1,
        ])->first();

        if (!$dashboard) {
            return '';
        }

        $classes = [
            'Modules\Expenses\Widgets\PendingExpenses',
            'Modules\Expenses\Widgets\ApprovedExpenses',
            'Modules\Expenses\Widgets\OutstandingExpenses',
        ];

        $widgets = Widget::where('dashboard_id', $dashboard->id)
            ->whereIn('class', $classes)
            ->orderBy('sort')
            ->get()
            ->filter(function ($widget) {
                return Widgets::canShow($widget->class);
            });

        return view('expenses::components.expense-claims-widgets', compact('widgets'));
    }
}
