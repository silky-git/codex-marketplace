<?php

namespace App\Widgets;

use App\Abstracts\Widget;
use App\Models\Setting\Category;

class ExpensesByCategory extends Widget
{
    public $default_name = 'widgets.expenses_by_category';

    public $description = 'widgets.description.expenses_by_category';

    public $report_class = 'App\Reports\ExpenseSummary';

    public function show()
    {

        $colors = ['#021DA5', '#C03744','#CC7914',  '#11E3AB', '#AAB8FE', '#05D99A'];
        $i = 0;

            Category::with('expense_transactions')->expense()->each(function ($category) use (&$i, $colors) {

            $amount = 0;

            $this->applyFilters($category->expense_transactions)->each(function ($transaction) use (&$amount) {
                $amount += $transaction->getAmountConvertedToDefault();
            });



            $color = $colors[$i % count($colors)];
            $this->addMoneyToDonut($color, $amount, $category->name);
            $i++;
                    });

        $chart = $this->getDonutChart(trans_choice('general.expenses', 2), '100%', 300, 6);

        $chart->options['legend']['width'] = 160;
        $chart->options['legend']['position'] = 'right';

        return $this->view('widgets.donut_chart', [
            'chart' => $chart,
        ]);
    }
}
