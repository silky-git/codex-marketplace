<?php

namespace App\BulkActions\Auth;

use App\Abstracts\BulkAction;
use App\Jobs\Auth\DeleteRole;
use App\Models\Auth\Role;

class Roles extends BulkAction
{
    public $model = Role::class;

    public $text = 'general.roles';

    public $path = [
        'group' => 'auth',
        'type' => 'roles',
    ];

    public $actions = [
        'delete'    => [
            'icon'          => 'delete',
            'name'          => 'general.delete',
            'message'       => 'bulk_actions.message.delete',
            'permission'    => 'delete-auth-roles',
        ],
    ];

    public function destroy($request)
    {
        $roles = $this->getSelectedRecords($request);

        foreach ($roles as $role) {
            try {
                $this->dispatch(new DeleteRole($role));
            } catch (\Exception $e) {
                flash($e->getMessage())->error()->important();
            }
        }
    }
}
