<?php

namespace Modules\Expenses\Http\Middleware;

use App\Models\Common\Contact;
use Closure;
use Illuminate\Http\Request;

class ClaimedByEmployee
{
    public function handle(Request $request, Closure $next)
    {
        if (user()->hasRole(['admin', 'manager'])) {
            return $next($request);
        }

        if (user()->hasRole('employee') && $this->associatedWithEmployee($request->route()->parameter('expense_claim'))) {
            return $next($request);
        }

        abort(403);
    }

    public function associatedWithEmployee($expense_claim): ?bool
    {
        if (!$expense_claim->employee_id) {
            return false;
        }

        $user_id = Contact::select('contacts.user_id')
            ->join('employees_employees', function ($join) use ($expense_claim) {
                $join->on('contacts.id', '=', 'employees_employees.contact_id')
                    ->where('employees_employees.id', $expense_claim->employee_id);
            })
            ->pluck('user_id')
            ->first();

        return user()->id === $user_id;
    }
}
