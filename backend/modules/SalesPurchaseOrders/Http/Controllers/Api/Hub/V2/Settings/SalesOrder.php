<?php

namespace Modules\SalesPurchaseOrders\Http\Controllers\Api\Hub\V2\Settings;

use App\Abstracts\Http\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SalesOrder extends Controller
{
    protected string $prefix = 'sales-purchase-orders.sales_order';

    public function show(): JsonResponse
    {
        $options = [
            'item_names' => [
                'hide'                     => trans('settings.invoice.hide.item_name'),
                'settings.invoice.item'    => trans('settings.invoice.item'),
                'settings.invoice.product' => trans('settings.invoice.product'),
                'settings.invoice.service' => trans('settings.invoice.service'),
                'custom'                   => trans('settings.invoice.custom'),
            ],
            'price_names' => [
                'hide'                   => trans('settings.invoice.hide.price'),
                'settings.invoice.price' => trans('settings.invoice.price'),
                'settings.invoice.rate'  => trans('settings.invoice.rate'),
                'custom'                 => trans('settings.invoice.custom'),
            ],
            'quantity_names' => [
                'hide'                      => trans('settings.invoice.hide.quantity'),
                'settings.invoice.quantity' => trans('settings.invoice.quantity'),
                'custom'                    => trans('settings.invoice.custom'),
            ],
            'payment_terms' => [
                '0'  => trans('settings.invoice.due_receipt'),
                '15' => trans('settings.invoice.due_days', ['days' => 15]),
                '30' => trans('settings.invoice.due_days', ['days' => 30]),
                '45' => trans('settings.invoice.due_days', ['days' => 45]),
                '60' => trans('settings.invoice.due_days', ['days' => 60]),
                '90' => trans('settings.invoice.due_days', ['days' => 90]),
            ],
        ];

        $settings = [
            'number_prefix'         => setting($this->prefix . '.number_prefix'),
            'number_digit'          => setting($this->prefix . '.number_digit'),
            'next_number'           => setting($this->prefix . '.number_next'),
            'payment_terms'         => setting($this->prefix . '.payment_terms'),
            'template'              => setting($this->prefix . '.template', 'default'),
            'color'                 => setting($this->prefix . '.color', 'purple-500'),
            'title'                 => setting($this->prefix . '.title', trans_choice('sales-purchase-orders::general.sales_orders', 1)),
            'subheading'            => setting($this->prefix . '.subheading'),
            'notes'                 => setting($this->prefix . '.notes'),
            'footer'                => setting($this->prefix . '.footer'),
            'item_name_input'       => setting($this->prefix . '.item_name'),
            'price_name_input'      => setting($this->prefix . '.price_name'),
            'quantity_name_input'   => setting($this->prefix . '.quantity_name'),
            'hide_item_description' => setting($this->prefix . '.hide_item_description'),
            'hide_amount'           => setting($this->prefix . '.hide_amount'),
        ];

        return $this->successResponses([
            'options'  => $options,
            'settings' => $settings
        ], 'Sales Order settings retrieved successfully.');
    }

    public function update(Request $request): JsonResponse
    {
        $inputs = $request->except(['company_id', '_token', '_method']);

        foreach ($inputs as $key => $value) {
            // Remove '_input' from keys and handle next_number mapping
            $dbKey = str_replace('_input', '', $key);
            $dbKey = ($dbKey === 'next_number') ? 'number_next' : $dbKey;

            setting([$this->prefix . '.' . $dbKey => $value]);
        }

        setting()->save();

        return $this->successResponses(
            $this->getFreshSettings(),
            trans('messages.success.updated', ['type' => trans_choice('sales-purchase-orders::general.sales_orders', 1)])
        );
    }

    protected function getFreshSettings(): array
    {
        return [
            'number_prefix'         => setting($this->prefix . '.number_prefix'),
            'number_digit'          => setting($this->prefix . '.number_digit'),
            'next_number'           => setting($this->prefix . '.number_next'),
            'payment_terms'         => setting($this->prefix . '.payment_terms'),
            'template'              => setting($this->prefix . '.template'),
            'color'                 => setting($this->prefix . '.color'),
            'title'                 => setting($this->prefix . '.title'),
            'subheading'            => setting($this->prefix . '.subheading'),
            'notes'                 => setting($this->prefix . '.notes'),
            'footer'                => setting($this->prefix . '.footer'),
            'item_name_input'       => setting($this->prefix . '.item_name'),
            'price_name_input'      => setting($this->prefix . '.price_name'),
            'quantity_name_input'   => setting($this->prefix . '.quantity_name'),
            'hide_item_description' => setting($this->prefix . '.hide_item_description'),
            'hide_amount'           => setting($this->prefix . '.hide_amount'),
        ];
    }
}
