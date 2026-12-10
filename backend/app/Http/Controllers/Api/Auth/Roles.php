<?php

namespace App\Http\Controllers\Api\Auth;

use App\Models\Auth\Role;
use App\Jobs\Auth\CreateRole;
use App\Jobs\Auth\DeleteRole;
use App\Jobs\Auth\UpdateRole;
use App\Models\Auth\Permission;
use App\Abstracts\Http\ApiController;
use App\Http\Resources\Api\RolesResource;
use App\Http\Requests\Auth\Role as Request;
use Illuminate\Http\Request as HttpRequest;

class Roles extends ApiController
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $roles = Role::collect();

        return $this->respond($roles);
    }

    /**
     * Show the role.
     *
     * @param  Role  $role
     * @return Response
     */
    public function show(Role $role,HttpRequest $request)
    {

        if(!$request->has('search')){
            $request->replace(['search' => 'pos']);
        }


        $permissions = Permission::when(!empty($request->search),function ($query) use ($request){
           return $query->where('name','LIKE','%'.$request->search.'%');
        })->get();

        foreach($permissions as $permission){
            $permission['enabled'] = $role->hasPermission($permission->name);
        }

        $role['permissions'] = $permissions;

        $role = RolesResource::make($role);

        return $this->respond($role);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  Request  $request
     *
     * @return Response
     */
    public function store(Request $request)
    {
        $response = $this->ajaxDispatch(new CreateRole($request));

        if ($response['success']) {

            $message = trans('messages.success.added', ['type' => trans_choice('general.roles', 1)]);

            return $this->respond($response, $message);
        }

        return $this->respondWithError($response);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  Role $role
     * @param  Request  $request
     *
     * @return Response
     */
    public function update(Role $role, Request $request)
    {
        $response = $this->ajaxDispatch(new UpdateRole($role, $request));

        if ($response['success']) {

            $message = trans('messages.success.updated', ['type' => $role->name]);

            return $this->respond($response, $message);
        }

        return $this->respondWithError($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  Role $role
     *
     * @return Response
     */
    public function destroy(Role $role)
    {
        $response = $this->ajaxDispatch(new DeleteRole($role));

        if ($response['success']) {
            $message = trans('messages.success.deleted', ['type' => $role->display_name]);

            return $this->respond($response, $message);
        }

        return $this->respondWithError($response);
    }

    private function getActionsAndPermission()
     {
        $permissions = [];
        $actions = ['read', 'create', 'update', 'delete'];

        foreach ($actions as $action) {
            $permissions[$action] = Permission::action($action)
            ->whereNot('name', 'LIKE', '%auth-permissions%')

            ->whereNot('name', 'create-common-companies')
            ->get()
            ->sortBy('title')->all();
        }

        return $permissions;
    }

    /**
     * Show the role permissions.
     *
     * @param  $id
     * @return Response
     */
    public function getRolePermissions($id)
    {
        $role = Role::find($id);

        $permissions = Permission::whereIn('name',$this->apiEnabled())->get();

        foreach($permissions as $permission){
            if(in_array($permission->name, $role->permissions()->pluck('name')->toArray())){
                $permission->enabled = true;
            }
        }

        $role['permissions'] = $permissions;

        $role = RolesResource::make($role);

        return $this->respond($role);
    }

    public function apiEnabled()
    {
        $enabledPermissions = [
            'read-sales-customers',
            'read-pos-orders',
            'read-pos-shift',
            'read-auth-permissions',
            'read-common-reports',
            'read-reports-expense-summary',
            'read-reports-income-summary',
            'read-reports-income-expense-summary',
            'read-reports-profit-loss',
            'read-reports-tax-summary',
            'read-reports-tax-summary-zip',
            'read-inventory-reports',
            'read-inventory-reports-item',
            'read-inventory-reports-item-summary',
            'read-inventory-reports-purchase-item',
            'read-inventory-reports-sale-item',
            'read-aged-receivables-payables-reports-aged-receivables',
            'read-aged-receivables-payables-reports-aged-payables',
            'read-double-entry-reports-general-ledger',
            'read-double-entry-reports-balance-sheet',
            'read-double-entry-reports-trial-balance',
            'read-double-entry-reports-journal-report',
            'read-budgets-reports-budget-vs-actual'
        ];

        return $enabledPermissions;
    }

}
