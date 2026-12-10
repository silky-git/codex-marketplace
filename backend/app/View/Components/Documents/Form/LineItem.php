<?php

namespace App\View\Components\Documents\Form;

use App\Abstracts\View\Components\Documents\Form as Component;

class LineItem extends Component
{
    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|string
     */
    public function render()
    {
        // TODO: Implement subscriptions items limit check here; if limit reached he can only view and add existing items else he can't add new items
        return view('components.documents.form.line-item');
    }
}
