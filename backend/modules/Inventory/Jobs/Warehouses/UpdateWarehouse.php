<?php

namespace Modules\Inventory\Jobs\Warehouses;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldUpdate;
use App\Models\Auth\User;
use Modules\Inventory\Models\Warehouse;
use Modules\Pos\Models\CashRegister;

class UpdateWarehouse extends Job implements ShouldUpdate
{
    public function handle(): Warehouse
    {
        $this->authorize();
        $this->checkIfUsersHasCashRegister();

        \DB::transaction(function () {
            $this->model->update($this->request->all());

            // Set default warehouse
            if ($this->request['default_warehouse']) {
                setting()->set('inventory.default_warehouse', $this->model->id);
                setting()->save();
            }
                   
            // Set spoilage warehouse
            if ($this->request['spoilage_warehouse']) {
                setting()->set('inventory.spoilage_warehouse', $this->model->id);
                setting()->save();
            }

            if ($this->request->has('users') && (user()->hasRole('admin') || user()->hasRole('manager'))) {
                $this->model->users()->syncWithPivotValues($this->request->users,["company_id" => company_id()]);
            } else {
                $this->model->users()->syncWithPivotValues([auth()->user()->id],["company_id" => company_id()]);
            }
        });

        return $this->model;
    }

    /**
     * Determine if this action is applicable.
     *
     * @return void
     */
    public function authorize()
    {
        if (!$this->request->get('enabled') && ($this->model->id == setting('inventory.default_warehouse'))) {
            $relationships[] = strtolower(trans_choice('general.companies', 1));

            $message = trans('messages.warning.disabled', ['name' => $this->model->name, 'text' => implode(', ', $relationships)]);

            throw new \Exception($message);
        }
    }

    public function getRelationships()
    {
        $rels = [
            'transactions' => 'transactions',
        ];

        return $this->countRelationships($this->model, $rels);
    }

    public function checkIfUsersHasCashRegister(){
        $check=true;
        $warehouse_users=$this->model->users()->pluck('id');
        foreach ($warehouse_users as $id){
            if (!in_array($id, $this->request['users'])){
                $cash_registers=CashRegister::where('user_id',$id)->count();
                $user=User::find($id);
                if ($cash_registers > 0){
                    $message = trans('messages.warning.warehouse_user_revocation', ['name' => $user->name]);
                    throw new \Exception($message);
                }
            }
        }
        return $check;
    }//checkIfWarehousesHasCashRegister
}
