<?php

namespace Modules\Shopify\Jobs;

use App\Abstracts\Job;
use App\Jobs\Common\UpdateContact;
use Modules\Shopify\Traits\Sync;

class UpdateCustomer extends Job
{
    use Sync;

    protected $customer;
    protected $currency;
    protected $request;

    /**
     * Create a new job instance.
     *
     * @param  $payment
     * @param  $transaction
     */
    public function __construct($customer, $request)
    {
        $this->customer = $customer;
        $this->request = $request;
        $this->selectCurrency($request['currency']);
    }

    /**
     * Execute the job.
     *
     * @return mixed
     */
    public function handle()
    {
        $customer_data = [
            'company_id' => company_id(),
            'type' => 'customer',
            'enabled' => 1,
            'name' => $this->request['first_name'] . ' ' . $this->request['last_name'],
            'email' => $this->request['email'] ?? null ,
            'currency_code' => $this->currency->code,
            'phone' => $this->request['phone'],
            'reference' => $this->request['id'],
            'created_from'  => source_name('shopify'),
        ];

        $address = $this->request['default_address'] ?? $this->request['addresses'];

        if ($address) {
            $customer_data = array_merge($customer_data, [
                'address' => $address['address1'] . "\n" . $address['address2'],
                'city' => $address['city'],
                'zip_code' => $address['zip'],
                'state'=> $address['province'],
                'country' => $address['country_code'],
            ]);
        }

        return $this->dispatch(new UpdateContact($this->customer,$customer_data));
    }
}
