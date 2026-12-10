<?php

namespace Modules\Expenses\View\Components;

use App\Models\Banking\Transaction;
use App\Models\Common\Contact;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\View\Component;
use Modules\Employees\Models\Employee;
use Modules\Expenses\Models\ExpenseClaim;

class ExpenseClaimsKanbanBoard extends Component
{
    public $to_report = 0;

    public $under_validation = 0;

    public $to_be_reimbursed = 0;

    private $employee;

    public function __construct()
    {
        if (user()->hasRole('employee')) {
            $contact = Contact::with('employee')->where('user_id', user_id())->first();

            $this->employee = optional($contact)->employee;
        }
    }

    public function render()
    {
        if (!$this->employee) {
            return '';
        }

        $grouped_amount = ExpenseClaim::select(['status', DB::raw('sum(amount) as sum_amount')])
            ->whereHas('details', function (Builder $query) {
                $query->where('employee_id', $this->employee->id);
            })
            ->where('status', '<>', 'paid')
            ->groupBy('status')
            ->get();

        foreach ($grouped_amount as $item) {
            switch ($item->status) {
                case 'draft':
                case 'refused':
                   $this->to_report += $item->sum_amount;
                   break;
                case 'pending':
                   $this->under_validation += $item->sum_amount;
                   break;
                case 'approved':
                case 'partial':
                   $this->to_be_reimbursed += $item->sum_amount;
                   break;
            }
        }

        $this->to_be_reimbursed -= $this->getPaidAmount();

        return view('expenses::components.expense-claims-kanban-board');
    }

    private function getPaidAmount()
    {
        $paid_claim_ids = ExpenseClaim::where('status', 'partial')
            ->whereHas('details', function (Builder $query) {
                $query->where('employee_id', $this->employee->id);
            })
            ->pluck('id');

        return Transaction::whereIn('document_id', $paid_claim_ids)
            ->sum('amount');
    }
}
