<?php

namespace App\BulkActions\Auth;

use App\Abstracts\BulkAction;
use App\Jobs\Auth\DeletePermission;
use App\Models\Auth\Permission;

class Permissions extends BulkAction
{
    public $model = Permission::class;

    public $text = 'general.permissions';

    public $path = [
        'group' => 'auth',
        'type' => 'permissions',
    ];

    public $actions = [
        'delete'    => [
            'icon'          => 'delete',
            'name'          => 'general.delete',
            'message'       => 'bulk_actions.message.delete',
            'permission'    => 'delete-auth-permissions',
        ],
    ];

    public function destroy($request)
    {
        $permissions = $this->getSelectedRecords($request);

        foreach ($permissions as $permission) {
            try {
                $this->dispatch(new DeletePermission($permission));
            } catch (\Exception $e) {
                flash($e->getMessage())->error()->important();
            }
        }
    }
}
