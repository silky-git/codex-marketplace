<?php

namespace Modules\DoubleEntry\Http\ViewComposers;

use App\Traits\Modules;
use Illuminate\View\View;
use Modules\DoubleEntry\View\Components\Accounts;

class Transactions
{
    use Modules;

    /**
     * Bind data to the view.
     *
     * @param  View  $view
     * @return void
     */
    public function compose(View $view)
    {
        if (!$this->moduleIsEnabled('double-entry')) {
            return;
        }

        $request = request();

        $section = 'account_id_input_end';

        $selected = null;

        if ($request->routeIs('transactions.edit')) {
            $transaction = $request->route('transaction');

            $ledger = $transaction->de_ledger()
                ->where('entry_type', 'item')
                ->first();

            if (is_null($ledger)) {
                return;
            }

            if (!is_null($ledger)) {
                $selected = $ledger->account->id;
            }
        }

        $accounts = new Accounts(selected:$selected);

        $key = $accounts->data();

        $content = $accounts->render()->with($key);

        $view->getFactory()->startPush($section, $content);
    }
}
