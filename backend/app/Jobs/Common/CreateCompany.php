<?php

namespace App\Jobs\Common;

use Carbon\Carbon;
use App\Abstracts\Job;
use App\Models\Common\Company;
use App\Interfaces\Job\HasOwner;
use App\Interfaces\Job\HasSource;
use Illuminate\Support\Facades\DB;
use App\Interfaces\Job\ShouldCreate;
use App\Events\Common\CompanyCreated;
use App\Events\Common\CompanyCreating;
use Illuminate\Support\Facades\Artisan;
use App\Models\Subscriptions\SubscriptionPlan;
use App\Models\Subscriptions\CompanySubscription;

class CreateCompany extends Job implements HasOwner, HasSource, ShouldCreate
{
    public function handle(): Company
    {
        $current_company_id = company_id();

        event(new CompanyCreating($this->request));

        \DB::transaction(function () {

            $this->model = Company::create($this->request->all());

            $this->model->makeCurrent();

            $this->callSeeds();

            $this->updateSettings();

            $this->addDefaultSubscriptionPlan();
        });

        event(new CompanyCreated($this->model));

        if (!empty($current_company_id)) {
            company($current_company_id)->makeCurrent();
        }

        return $this->model;
    }

    protected function callSeeds(): void
    {
        // Set custom locale
        if ($this->request->has('locale')) {
            app()->setLocale($this->request->get('locale'));
        }

        // Company seeds
        Artisan::call('company:seed', [
            'company' => $this->model->id,
            'type' => $this->request->type ?? 'business',
        ]);

        if (!$user = user()) {
            return;
        }

        // Attach company to user logged in
        $user->companies()->attach($this->model->id);

        // User seeds
        Artisan::call('user:seed', [
            'user' => $user->id,
            'company' => $this->model->id,
        ]);
    }

    protected function updateSettings(): void
    {
        if ($this->request->file('logo')) {
            $company_logo = $this->getMedia($this->request->file('logo'), 'settings', $this->model->id);

            if ($company_logo) {
                $this->model->attachMedia($company_logo, 'company_logo');

                setting()->set('company.logo', $company_logo->id);
            }
        }

        // Create settings
        setting()->set([
            'company.name' => $this->request->get('store_name'),
            'company.legal_name' => $this->request->get('legal_name'),
            'company.email' => $this->request->get('email'),
            'company.tax_number' => $this->request->get('vat_number'),
            'company.phone' => $this->request->get('phone'),
            'company.address' => $this->request->get('address'),
            'company.city' => $this->request->get('city'),
            'company.zip_code' => $this->request->get('zip_code'),
            'company.state' => $this->request->get('state'),
            'company.country' => $this->request->get('country'),
            'company.street' => $this->request->get('street'),
            'company.cr_name' => $this->request->get('cr_name'),
            'company.cr_number' => $this->request->get('cr_number') ?? '',
            'company.cr_expire_date' => $this->request->get('cr_expire_date'),
            'company.main_company_category' => $this->request->get('main_company_category'),
            'company.company_category' => $this->request->get('company_category'),
            'default.currency' => $this->request->get('currency', "SAR"),
            'default.locale' => $this->request->get('locale', 'en-GB'),
        ]);

        if (!empty($this->request->settings)) {
            foreach ($this->request->settings as $name => $value) {
                setting()->set([$name => $value]);
            }
        }

        setting()->save();
    }

    protected function addDefaultSubscriptionPlan(): void
    {

        $request = $this->request->all();
        $plan = SubscriptionPlan::firstOrNew(
            ["name->en-GB" => "Default Plan"],
            [
                "name" => ["en-GB" => "Default Plan"],
                "duration" => 30,
                "features" => json_encode([
                    "bills" => 100,
                    "items" => 50,
                    "users" => 1,
                    "vendors" => 5,
                    "invoices" => 100,
                    "customers" => 15,
                    "warehouses" => 1,
                    "device_limits" => [
                        "mobile" => "unlimited",
                        "tablet" => "unlimited",
                        "terminal" => "unlimited"
                    ]
                ]),
                "price" => 0,
                "enabled" => 1
            ]
        );

        // If it's new, it has no id yet → save it
        if (! $plan->exists) {
            $plan->save();
        }

        CompanySubscription::create([
            "company_id" => $this->model->id,
            "plan_id"    => $plan->id, // now not null
            "features"   => $plan->features,
            "start_date" => Carbon::now()->format("Y-m-d"),
            "end_date"   => Carbon::now()->addDays($plan->duration)->format("Y-m-d"),
            "enabled"    => 1
        ]);
    }
}
