<?php

namespace App\Jobs\Common;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldUpdate;
use App\Jobs\Auth\CreateUser;
use App\Models\Auth\Role;
use App\Models\Auth\User;
use App\Models\Common\Contact;
use Illuminate\Support\Str;
use Modules\DoubleEntry\Models\Account as Coa;
use App\Models\Module\Module;
use Modules\DoubleEntry\Models\Type;

class UpdateContact extends Job implements ShouldUpdate
{
    public function handle(): Contact
    {
        $this->authorize();

        \DB::transaction(function () {
            if ($this->request->get('create_user', 'false') === 'true') {
                $this->createUser();
            } elseif ($this->model->user) {
                $this->model->user->update($this->request->all());
            }


            if (in_array($this->request->get('create_chart_of_account'), ['true', '1', 1, true])) {
                $this->createChartOfAccounts($this->request, $this->model);
            }

            // Upload logo
            if ($this->request->file('logo')) {
                $media = $this->getMedia($this->request->file('logo'), Str::plural($this->model->type));

                $this->model->attachMedia($media, 'logo');
            }



            $this->model->update($this->request->all());
        });

        return $this->model;
    }

    /**
     * Determine if this action is applicable.
     */
    public function authorize(): void
    {
        if (($this->request['enabled'] == 0) && ($relationships = $this->getRelationships())) {
            $message = trans('messages.warning.disabled', ['name' => $this->model->name, 'text' => implode(', ', $relationships)]);

            throw new \Exception($message);
        }
    }

    public function createUser(): void
    {
        // Check if user exist
        if ($user = User::where('email', $this->request['email'])->first()) {
            $message = trans('messages.error.customer', ['name' => $user->name]);

            throw new \Exception($message);
        }

        $customer_role_id = Role::all()->filter(function ($role) {
            return $role->hasPermission('read-client-portal');
        })->pluck('id')->first();

        $this->request->merge([
            'locale' => setting('default.locale', 'en-GB'),
            'roles' => $customer_role_id,
            'companies' => [$this->request->get('company_id')],
        ]);

        $user = $this->dispatch(new CreateUser($this->request));

        $this->request['user_id'] = $user->id;
    }

    public function getRelationships(): array
    {
        $rels = [
            'transactions' => 'transactions',
        ];

        if ($this->model->type == 'customer') {
            $rels['invoices'] = 'invoices';
        } else {
            $rels['bills'] = 'bills';
        }

        return $this->countRelationships($this->model, $rels);
    }

    public function createChartOfAccounts($request, $contact)
    {

        if (Module::alias('double-entry')->enabled()->first()) {

            $current_asset_id = "";
            $account_id = '';


            if ($request->type == "vendor") {
                $current_asset_id = optional(Type::name('double-entry::types.current_liability')->first())->id;
                $account_id = setting('double-entry.vendor_account') ?? optional(Coa::code("5000")->first())->id;
            } else if ($request->type == "customer") {
                $current_asset_id = optional(Type::name('double-entry::types.current_asset')->first())->id;
                $account_id = setting('double-entry.customer_account') ?? optional(Coa::code("5001")->first())->id;
            }


            if (empty($current_asset_id)) {
                return;
            }

            if (empty(Coa::name($request->name)->first())) {

                $t =  Coa::create([
                    'name' => $request->name,
                    'description' => $request->name,
                    'type_id' => $current_asset_id,
                    'code' => mt_rand(100, 999) . $contact->id,
                    'enabled' => 1,
                    'account_id' => $account_id,
                    'company_id' => company_id(),
                ]);
            }
        }
    }
}
