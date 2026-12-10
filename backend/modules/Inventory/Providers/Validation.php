<?php

namespace Modules\Inventory\Providers;

use Illuminate\Support\ServiceProvider;
use App\Http\Requests\Document\Document;
use Modules\Inventory\Models\Item as InventoryItem;
use Modules\Inventory\Services\Validation as ServiceValidation;
use Modules\Inventory\Models\DocumentItem;
use App\Models\Document\Document as DocumentModel;

class Validation extends ServiceProvider
{
    /**
     * Indicates if loading of the provider is deferred.
     *
     * @var bool
     */
    protected $defer = false;

    /**
     * Boot the application events.
     *
     * @return void
     */
    public function boot()
    {
        $request = $this->app['request'];

        if ($request->segment(3) != 'invoices') {
            return;
        }

        $this->app['validator']->resolver(function ($translator, $data, $rules, $messages, $attributes) {
            if (isset($data['items'])) {
                foreach ($data['items'] as $key => $value) {
                    if (!empty($rules['items.' . $key  . '.quantity'])) {
                        $rules['items.' . $key  . '.quantity'].= '|quantity';
                    }

                    if (!empty($rules['quantity'])) {
                        $rules['quantity'].= '|quantity';
                    }
                }
            }

            return new ServiceValidation($translator, $data, $rules, $messages, $attributes);
        });

        $this->app['validator']->extend('quantity', function ($attribute, $value, $parameters, &$validator) use ($request) {
            $status = true;

            if (setting('inventory.negative_stock')) {
                return $status;
            }

            $attibutes = explode('.', $attribute);

            $item = $request['items'][$attibutes[1]];

            if (empty($item['warehouse_id'])) {
                return $status;
            }

            $inventory_stock = InventoryItem::where('item_id', $item['item_id'])
                                            ->where('warehouse_id', $item['warehouse_id'])
                                            ->first();

            if (empty($inventory_stock)){
                return $status;
            }

            if ($request['order_number'] != null){
                // TODO: Check is this the best way to increase the $inventory_stock? should it be added with reserved_stock or the related item quantity?
                // Because sale order can be converted to invoice multiple times, so the opening_stock, will be increased multiple times from event document created
                $sales_order = DocumentModel::where('document_number', $request['order_number'])->first();
                $sales_order_item_qty = DocumentItem::where('document_id', $sales_order->id)->where('item_id', $item['item_id'])->value('quantity');

                $inventory_stock = $sales_order->type == 'sales-order' ? $inventory_stock->opening_stock + (float) $sales_order_item_qty : $inventory_stock->opening_stock;
            }else{
                $inventory_stock = $inventory_stock->opening_stock;
            }
            if (empty($inventory_stock)) {
                return $status;
            }

            if ($item['quantity'] > $inventory_stock) {
                $status = false;

                $validator->fallbackMessages['quantity'] = trans('inventory::general.invalid_stock', ['stock' => $inventory_stock]);
            }

            return $status;
        },
            trans('inventory::general.invalid_stock', ['stock' => 0])
        );
    }

    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Get the services provided by the provider.
     *
     * @return array
     */
    public function provides()
    {
        return [];
    }
}
