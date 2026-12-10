<?php

namespace Modules\VendorStatement\View\Components;

use App\Abstracts\View\Components\Documents\Template as Component;
use Modules\VendorStatement\Helpers\StatementData;

class Template extends Component
{
    public $vendor;

    public $summary = [];

    public $items = [];

    public $dateFrom;

    public $dateUntil;

    public function __construct($vendor, $dateFrom, $dateUntil)
    {
        parent::__construct('vendor-statement', $vendor);
        $this->vendor = $vendor;
        $this->dateFrom = $dateFrom;
        $this->dateUntil = $dateUntil;

        $this->summary = StatementData::getStatementSummary($vendor, $dateFrom, $dateUntil);
        $this->items = StatementData::getStatementItems($vendor, $dateFrom, $dateUntil, $this->summary['opening_balance']);

    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|string
     */
    public function render()
    {
        return view('vendor-statement::templates.default');
    }
}
