<?php

namespace Modules\Expenses\View\Components;

use Illuminate\Support\Facades\Date;
use App\Abstracts\View\Components\Documents\Show as Component;

class ExpenseClaimsShowApproval extends Component
{
    public $expense_claim;

    public $description;

    /**
     * Class constructor.
     */
    public function __construct($expense_claim = null, $description = null)
    {
        $this->expense_claim = $expense_claim;
        $this->description = $this->getDescription($description);
    }

    protected function getDescription($description)
    {
        if (!is_null($description)) {
            return $description;
        }

        $description = trans_choice('general.statuses', 1) . ': ';

        if ($this->expense_claim->status === 'approved' ||
            $this->expense_claim->status === 'partial' ||
            $this->expense_claim->status === 'paid') {
            $description .= trans('expenses::expense_claims.messages.status.approve.approved', ['date' => Date::parse($this->expense_claim->approved_at)->format(company_date_format())]);
        } elseif ($this->expense_claim->status === 'refused') {
            $description .= trans('expenses::expense_claims.messages.status.approve.refused', ['reason' => empty($this->expense_claim->reason) ? trans('expenses::expense_claims.none_provided') : $this->expense_claim->reason]);
        } else {
            $description .= trans('expenses::expense_claims.messages.status.approve.' . $this->expense_claim->status);
        }

        return $description;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|string
     */
    public function render()
    {
        return view('expenses::components.expense-claims-show-approval');
    }
}
