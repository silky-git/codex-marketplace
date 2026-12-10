<?php

namespace Modules\Expenses\Http\Controllers;

use App\Abstracts\Http\Controller;
use App\Models\Common\Company;

class Approvers extends Controller
{
    public function __construct()
    {
        //
    }

    public function index()
    {
        $query = Company::find(company_id())
            ->users()
            ->wherePermissionIs('update-expenses-approve-expense-claims');

        $approvers = $this->collect($query, 'name');

        return $this->response('', compact('approvers'));
    }

    private function collect($query, string $sort = 'name')
    {
        $request = request();

        $search = $request->get('search');

        $query->usingSearchString($search)->sortable($sort);

        if ($request->expectsJson() && $request->isNotApi()) {
            return $query->get();
        }

        $limit = $request->get('limit', setting('default.list_limit', '25'));

        return $query->paginate($limit);
    }
}
