<?php

namespace App\View\Components\Documents\Show;

use App\Abstracts\View\Components\Documents\Show as Component;
use App\Traits\Modules;
class Content extends Component
{
    use Modules;

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|string
     */
    public function render()
    {
        $warehouse_enabled = $this->moduleIsEnabled('warehouse');
        return view('components.documents.show.content', compact('warehouse_enabled'));
    }
}
