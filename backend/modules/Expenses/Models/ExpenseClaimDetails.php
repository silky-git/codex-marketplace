<?php

namespace Modules\Expenses\Models;

use App\Abstracts\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Employees\Models\Employee;

class ExpenseClaimDetails extends Model
{
    protected $table = 'expenses_expense_claim_details';

    protected $fillable = [
        'company_id',
        'document_id',
        'employee_id',
        'approver_id',
        'reimburse',
        'reason',
    ];

    protected $casts = [
        'reimburse' => 'boolean',
    ];

    protected $searchStringColumns = [
        'employee_id' => ['searchable' => true],
    ];

    public function expense_claim(): BelongsTo
    {
        return $this->belongsTo(ExpenseClaim::class, 'document_id');
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
