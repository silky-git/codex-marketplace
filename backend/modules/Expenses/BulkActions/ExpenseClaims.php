<?php

namespace Modules\Expenses\BulkActions;

use App\Abstracts\BulkAction;
use App\Events\Document\DocumentCancelled;
use App\Jobs\Document\DeleteDocument;
use App\Models\Document\Document;
use Exception;
use Modules\Expenses\Events\ExpenseClaimApproved;

class ExpenseClaims extends BulkAction
{
    public $model = Document::class;

    public $text = 'expenses::general.expense_claims';

    public $path = [
        'group' => 'expenses',
        'type' => 'expense-claims',
    ];

    public $actions = [
        'approved'  => [
            'name'       => 'expenses::expense_claims.mark_approved',
            'message'    => 'expenses::bulk_actions.message.approved',
            'permission' => 'update-expenses-expense-claims',
        ],
        'cancelled' => [
            'icon'       => 'cancel',
            'name'       => 'general.cancel',
            'message'    => 'expenses::bulk_actions.message.cancelled',
            'permission' => 'update-expenses-expense-claims',
        ],
        'delete'    => [
            'icon'       => 'delete',
            'name'       => 'general.delete',
            'message'    => 'expenses::bulk_actions.message.delete',
            'permission' => 'delete-expenses-expense-claims',
        ],
    ];

    public function approved($request)
    {
        $expense_claims = $this->getSelectedRecords($request);

        foreach ($expense_claims as $expense_claim) {
            event(new ExpenseClaimApproved($expense_claim));
        }
    }

    public function cancelled($request)
    {
        $expense_claims = $this->getSelectedRecords($request);

        foreach ($expense_claims as $expense_claim) {
            event(new DocumentCancelled($expense_claim));
        }
    }

    public function destroy($request)
    {
        $expense_claims = $this->getSelectedRecords($request);

        foreach ($expense_claims as $expense_claim) {
            try {
                $this->dispatch(new DeleteDocument($expense_claim));
            } catch (Exception $e) {
                flash($e->getMessage())->error()->important();
            }
        }
    }
}
