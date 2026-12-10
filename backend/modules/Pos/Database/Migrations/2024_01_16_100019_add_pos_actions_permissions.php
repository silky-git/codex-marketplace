<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use App\Abstracts\Model;

use Illuminate\Database\Migrations\Migration;
use App\Traits\Permissions as Helper;
use Illuminate\Support\Facades\Log;

class AddPosActionsPermissions extends Migration
{
    use Helper;
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        try {
            Model::unguard();
            $applyGlobalScopes = false;
            $permissions = [
                'pos-table'         => 'r',
                'pos-scan-mode'         => 'r',
                'pos-suspend'         => 'r',
                'pos-price-inquiry'         => 'r',
                'pos-manage-item'         => 'c,r,u,d',

            ];
            Log::error('admin roles');
            Log::error(json_encode($this->getDefaultAdminRoles()));
            Log::error('cashier roles');
            Log::error(json_encode($this->getDefaultCashierRoles()));
            $this->attachPermissionsToAdminRoles($permissions, $applyGlobalScopes);
            $this->attachPermissionsToCashierRoles($permissions, $applyGlobalScopes);
            Model::reguard();
        } catch (\Exception $e) {
            Log::error('permission migration issue');
            Log::error($e->getMessage());
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
}
