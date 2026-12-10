<?php

namespace App\Http\Controllers\Auth;

use App\Abstracts\Http\Controller;
use App\Http\Requests\Auth\Role as Request;
use App\Jobs\Auth\CreateRole;
use App\Jobs\Auth\DeleteRole;
use App\Jobs\Auth\UpdateRole;
use App\Models\Auth\Permission;
use App\Models\Auth\Role;
use Illuminate\Support\Str;

class Roles extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $roles = Role::collect();
        return $this->response('auth.roles.index', compact('roles'));
    }

    /**
     * Show the form for viewing the specified resource.
     *
     * @return Response
     */
    public function show()
    {
        return redirect()->route('roles.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        list(
            $permissions,
            $actions,
            $allPermissionsIds,
            $readPermissionsIds,
            $createPermissionsIds,
            $updatePermissionsIds,
            $deletePermissionsIds,
            $readClientPortal,
            $readAdminPortal
        ) = $this->getActionsAndPermission();

        return view('auth.roles.create',
            compact(
                'actions',
                'permissions',
                'allPermissionsIds',
                'readPermissionsIds',
                'createPermissionsIds',
                'updatePermissionsIds',
                'deletePermissionsIds',
                'readClientPortal',
                'readAdminPortal'
            )
        );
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
            $response['redirect'] = route('roles.index');

            $message = trans('messages.success.added', ['type' => trans_choice('general.roles', 1)]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('roles.create');

            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  Role  $role
     *
     * @return Response
     */
    public function edit(Role $role)
    {
        $permissions = Permission::all()->toArray();

        $permissionCategories = array_map(function($permission) {
            return explode('-', $permission['name'])[1];
        }, $permissions);

        $availablePermissions = [];

        foreach(array_unique($permissionCategories) as $category){

            $realtedPermissions = Permission::where('name', 'LIKE', '%'.$category.'%')->get()->sortBy('title');

            foreach($realtedPermissions as $realtedPermission){
                $availablePermissions[ucwords($category)][$realtedPermission->title][$realtedPermission->id] = explode('-', $realtedPermission->name)[0];
            }
        }
        // dd($availablePermissions);
        list(
            $permissions,
            $actions,
            $allPermissionsIds,
            $readPermissionsIds,
            $createPermissionsIds,
            $updatePermissionsIds,
            $deletePermissionsIds,
            $readClientPortal,
            $readAdminPortal
        ) = $this->getActionsAndPermission();

        return view('auth.roles.edit', compact(
            'role',
            'actions',
            'permissions',
            'allPermissionsIds',
            'readPermissionsIds',
            'createPermissionsIds',
            'updatePermissionsIds',
            'deletePermissionsIds',
            'readClientPortal',
            'readAdminPortal',
            'availablePermissions'
        ));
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
            $response['redirect'] = route('roles.index');

            $message = trans('messages.success.updated', ['type' => $role->display_name]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('roles.edit', $role->id);

            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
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

        $response['redirect'] = route('roles.index');

        if ($response['success']) {
            $message = trans('messages.success.deleted', ['type' => $role->display_name]);

            flash($message)->success();
        } else {
            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    private function getActionsAndPermission() : array {
        $permissions = [];
        $actions = ['read', 'create', 'update', 'delete'];

        foreach ($actions as $action) {
            $permissions[$action] = Permission::action($action)
            ->whereNot('name', 'LIKE', '%auth-permissions%')

            ->whereNot('name', 'create-common-companies')
            ->get()
            ->sortBy('title')->all();
        }

        $allPermissions = collect($permissions)->collapse();
        $allPermissionsIds    = $allPermissions->pluck('id');
        $readPermissionsIds   = collect($permissions['read'])->pluck('id');
        $createPermissionsIds = collect($permissions['create'])->pluck('id');
        $updatePermissionsIds = collect($permissions['update'])->pluck('id');
        $deletePermissionsIds = collect($permissions['delete'])->pluck('id');
        $readClientPortal     = $allPermissions->where('name', 'read-client-portal')->first()?->value('id');
        $readAdminPortal      = $allPermissions->where('name', 'read-admin-portal')->first()?->value('id');

        return array(
            $permissions,
            $actions,
            $allPermissionsIds,
            $readPermissionsIds,
            $createPermissionsIds,
            $updatePermissionsIds,
            $deletePermissionsIds,
            $readClientPortal,
            $readAdminPortal
        );
    }
}
