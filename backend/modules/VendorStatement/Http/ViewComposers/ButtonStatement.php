<?php

namespace Modules\VendorStatement\Http\ViewComposers;

use Illuminate\View\View;

class ButtonStatement
{

    /**
     * Bind data to the view.
     *
     * @param View $view
     *
     * @return void
     */
    public function compose(View $view)
    {
        $vendor = $view->getData();

        $view->getFactory()->startPush('edit_button_end', view('vendor-statement::statements.button', compact('vendor')));
    }
}
