<?php

namespace Modules\Shopify\Traits;

use App\Jobs\Common\CreateItem;
use App\Jobs\Setting\CreateCurrency;
use App\Jobs\Setting\CreateTax;
use App\Models\Common\Contact;
use App\Models\Common\Item;
use App\Models\Setting\Currency;
use App\Models\Setting\Tax;
use Modules\Shopify\Jobs\CreateCustomer;

Trait Sync
{
    protected function selectCurrency($currency_code)
    {
        if (is_null(config('money.' . $currency_code))) {
            $currency_code = setting('default.currency');
        }

        $this->currency = Currency::where('code', $currency_code)->first();

        if (empty($this->currency)) {
            $this->currency = $this->dispatch(new CreateCurrency([
                'company_id'    => company_id(),
                'name'          => config('money.' . $currency_code . '.name'),
                'code'          => $currency_code,
                'rate'          => 1,
                'decimal_mark'  => '.',
                'created_from'  => source_name('shopify'),
            ]));

            config(['money.' . $this->currency->code . '.rate' => 1]);
        }
    }

    protected function selectCustomer()
    {
        $customer = Contact::customer()->email($this->request['customer']['email'])->first();

        if (is_null($customer)) {
            $customer = $this->dispatch(new CreateCustomer($this->request['customer']));
        }

        $this->customer = $customer;
    }

    protected function addItems($items)
    {
        foreach ($items as $order_item) {
            $parameters = [
                'company_id'        => company_id(),
                'name'              => $order_item['title'] . ' (' . $order_item['variant_title'] . ')',
                'enabled'           => true,
                'created_from'      => source_name('shopify')
            ];

            $item = Item::where($parameters)->first();

            if (is_null($item)) {
                $item = $this->dispatch(new CreateItem(array_merge($parameters ,[
                    'sale_price'        => 0,
                    'purchase_price'    => 0,
                ])));
            }

            $this->items[] = [
                'type'              => 'invoice',
                'name'              => $item->name,
                'item_id'           => $item->id,
                'price'             => $order_item['price'],
                'quantity'          => $order_item['quantity'],
                'currency'          => $this->currency->code,
                'tax_ids'           => $this->getTaxes($order_item['tax_lines']),
                'discount'          => $order_item['total_discount'],
                'discount_type'     => ''
            ];
        }
    }

    protected function getShipping($ships)
    {
        foreach ($ships as $ship) {
            $totals[] = [
                'code'      => 'shipping',
                'name'      => $ship['title'],
                'amount'    => $ship['discounted_price'],
                'operator'  => 'addition'
            ];
        }

        return $totals ?? null;
    }

    protected function getTaxes($taxes)
    {
        foreach ($taxes as $tax) {
            $tax_parameters = [
                'company_id' => company_id(),
                'name' => $tax['title'],
                'rate' => $tax['rate'] * 100,
                'type' => 'normal',
                'enabled' => '1',
                'created_from'  => source_name('shopify'),
            ];

            $tax_model = Tax::where($tax_parameters)->first();

            if (empty($tax_model)) {
                $tax_model = $this->dispatch(new CreateTax($tax_parameters));
            }

            $tax_ids[] = $tax_model->id;
        }

        return $tax_ids ?? null;
    }
}
