<?php

namespace App\Jobs\Auth;

use App\Abstracts\Job;
use App\Events\Auth\UserUpdated;
use App\Events\Auth\UserUpdating;
use App\Interfaces\Job\ShouldUpdate;
use App\Models\Auth\User;
use App\Models\Common\Company;
use Illuminate\Support\Facades\Artisan;
use Modules\Inventory\Models\Warehouse;
use Modules\Pos\Models\CashRegister;

class UpdateUser extends Job implements ShouldUpdate
{
    public function handle(): User
    {
        $this->authorize();
        $this->checkIfWarehousesHasCashRegister();

        // Do not reset password if not entered/changed
        if (empty($this->request['password'])) {
            unset($this->request['current_password']);
            unset($this->request['password']);
            unset($this->request['password_confirmation']);
        }

        event(new UserUpdating($this->model, $this->request));

        \DB::transaction(function () {
            $this->model->update($this->request->input());

            // Upload picture
            if ($this->request->file('picture')) {
                $media = $this->getMedia($this->request->file('picture'), 'users');

                $this->model->attachMedia($media, 'picture');
            }

            if ($this->request->has('roles')) {
                $this->model->roles()->sync($this->request->get('roles'));
            }

            if ($this->request->has('companies')) {
                if (app()->runningInConsole() || request()->isInstall()) {
                    $sync = $this->model->companies()->sync($this->request->get('companies'));
                } else {
                    $user = user();

                    $companies = $user->withoutEvents(function () use ($user) {
                        return $user->companies()->whereIn('id', $this->request->get('companies'))->pluck('id');
                    });

                    if ($companies->isNotEmpty()) {
                        $sync = $this->model->companies()->sync($companies->toArray());
                    }
                }
            }

            if ($this->request->has('warehouses') && (user()->hasRole('admin') || user()->hasRole('manager'))) {
                // dd($this->request->warehouses);
                $this->model->warehouses()->syncWithPivotValues($this->request->warehouses, ["company_id" => company_id()]);
            }

            //update user allowed devices
            $this->model->allowedDevices()->delete();
            if ($this->request->has('devices')) {
                $devices = $this->request->get('devices');
                foreach ($devices as $device) {
                    $this->model->allowedDevices()->create([
                        'device_id' => $device['device_id'] ?? null,
                        'device_type' => $device['device_type'],
                        'company_id'  => company_id(),
                    ]);
                }
            }

            if ($this->model->contact) {
                $this->model->contact->update($this->request->input());
            }

            if (isset($sync) && !empty($sync['attached'])) {
                foreach ($sync['attached'] as $id) {
                    $company = Company::find($id);

                    Artisan::call('user:seed', [
                        'user' => $this->model->id,
                        'company' => $company->id,
                    ]);
                }
            }
        });

        event(new UserUpdated($this->model, $this->request));

        return $this->model;
    }

    /**
     * Determine if this action is applicable.
     */
    public function authorize(): void
    {
        // Can't disable yourself
        if (($this->request->get('enabled', 1) == 0) && ($this->model->id == user()->id)) {
            $message = trans('auth.error.self_disable');

            throw new \Exception($message);
        }
    }

    private function checkIfWarehousesHasCashRegister()
    {

        $check = true;
        if ((user()->hasRole('admin') || user()->hasRole('manager'))) {
            $usersWarehouse = $this->model->warehouses->pluck('id');
            if (!empty($this->request['warehouses']) && $usersWarehouse->count() > 0) {
                foreach ($usersWarehouse as $id) {
                    if (!in_array($id, $this->request['warehouses'])) {
                        $cash_registers = CashRegister::where('warehouse_id', $id)->where('user_id', $this->model->id)->count();
                        $warehouse = Warehouse::find($id);
                        if ($cash_registers > 0) {
                            $message = trans('messages.warning.warehouse_revocation', ['name' => $warehouse->name]);
                            throw new \Exception($message);
                        }
                    }
                }
            }
        }
        return $check;
    } //checkIfWarehousesHasCashRegister
}
