<?php

namespace App\Http\Controllers\Api\Auth;

use App\Abstracts\Http\ApiController;
use App\Http\Requests\Auth\Permission as Request;
use App\Jobs\Auth\CreatePermission;
use App\Jobs\Auth\DeletePermission;
use App\Jobs\Auth\UpdatePermission;
use App\Models\Auth\Permission;

class Permissions extends ApiController
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $permissions = Permission::collect();

        return $this->respond($permissions);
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
        // $response = $this->ajaxDispatch(new CreatePermission($request));

        // if ($response['success']) {

        //     $message = trans('messages.success.added', ['type' => trans_choice('general.permissions', 1)]);

        //    return $this->respond($response, $message);
        // } 

        // return $this->respondWithError($response, 500);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  Permission $permission
     * @param  Request $request
     *
     * @return Response
     */
    public function update(Permission $permission, Request $request)
    {
        // $response = $this->ajaxDispatch(new UpdatePermission($permission, $request));

        // if ($response['success']) {

        //     $message = trans('messages.success.updated', ['type' => $permission->display_name]);

        //     return $this->respond($response, $message);
        // } 

        // return $this->respondWithError($response, 500);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  Permission $permission
     *
     * @return Response
     */
    public function destroy(Permission $permission)
    {
        // $response = $this->ajaxDispatch(new DeletePermission($permission));

        // if ($response['success']) {
        //     $message = trans('messages.success.deleted', ['type' => $permission->display_name]);

        //     return $this->respond($response, $message);
        // }

        // return $this->respondWithError($response, 500);
    }
}
