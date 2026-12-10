<?php

namespace App\Jobs\Document;

use App\Abstracts\Job;
use App\Traits\DateTime;
use App\Traits\Currencies;
use App\Models\Setting\Tax;
use Illuminate\Support\Str;
use App\Jobs\Common\CreateItem;
use App\Interfaces\Job\HasOwner;
use App\Interfaces\Job\HasSource;
use App\Models\Document\Document;
use App\Interfaces\Job\ShouldCreate;
use App\Models\Document\DocumentTotal;
use App\Http\Controllers\Settings\Company;
use App\Models\Common\Company as CommonCompany;
use Modules\Inventory\Jobs\Histories\CreateHistory;
use Modules\Inventory\Models\Item as InventoryItem;
use Modules\Inventory\Models\History as InventoryHistory;
use Modules\Inventory\Models\DocumentItem as InventoryDocumentItem;

class CreateDocumentItemsAndTotals extends Job implements HasOwner, HasSource, ShouldCreate
{
    use Currencies, DateTime;

    protected $document;

    public function __construct(Document $document, $request)
    {
        $this->document = $document;

        parent::__construct($request);
    }

    public function handle(): void
    {
        $precision = config('money.' . $this->document->currency_code . '.precision');

        list($sub_total, $actual_total, $discount_amount_total, $taxes) = $this->createItems();

        $sort_order = 1;

        // Add sub total
        $existingDocumentSubTotal = DocumentTotal::where('company_id', $this->document->company_id)
            ->where('type', $this->document->type)
            ->where('document_id', $this->document->id)
            ->where('code', 'sub_total')
            ->where('name', 'invoices.sub_total')
            ->first();

        if ($existingDocumentSubTotal) {
            $existingDocumentSubTotal->amount += round($sub_total, $precision);
            $existingDocumentSubTotal->save();
        } else {
            DocumentTotal::create([
                'company_id' => $this->document->company_id,
                'type' => $this->document->type,
                'document_id' => $this->document->id,
                'code' => 'sub_total',
                'name' => 'invoices.sub_total',
                'amount' => round($sub_total, $precision),
                'sort_order' => $sort_order,
                'created_from' => $this->request['created_from'],
                'created_by' => $this->request['created_by'],
            ]);
        }

        $this->request['amount'] += $actual_total;

        $sort_order++;

        // Add discount
        if ($discount_amount_total > 0) {
            DocumentTotal::create([
                'company_id' => $this->document->company_id,
                'type' => $this->document->type,
                'document_id' => $this->document->id,
                'code' => 'item_discount',
                'name' => 'invoices.item_discount',
                'amount' => round($discount_amount_total, $precision),
                'sort_order' => $sort_order,
                'created_from' => $this->request['created_from'],
                'created_by' => $this->request['created_by'],
            ]);

            $sort_order++;
        }

        if (!empty($this->request['discount'])) {
            if ($this->request['discount_type'] === 'percentage') {
                $discount_total = ($sub_total - $discount_amount_total) * ($this->request['discount'] / 100);
            } else {
                $discount_total = $this->request['discount'];
            }

            DocumentTotal::create([
                'company_id' => $this->document->company_id,
                'type' => $this->document->type,
                'document_id' => $this->document->id,
                'code' => 'discount',
                'name' => 'invoices.discount',
                'amount' => round($discount_total, $precision),
                'sort_order' => $sort_order,
                'created_from' => $this->request['created_from'],
                'created_by' => $this->request['created_by'],
            ]);

            $sort_order++;
        }

        // Add taxes
        if (!empty($taxes)) {
            foreach ($taxes as $tax) {
                DocumentTotal::create([
                    'company_id' => $this->document->company_id,
                    'type' => $this->document->type,
                    'document_id' => $this->document->id,
                    'code' => 'tax',
                    'name' => Str::ucfirst($tax['name']),
                    'amount' => round(abs($tax['amount']), $precision),
                    'sort_order' => $sort_order,
                    'created_from' => $this->request['created_from'],
                    'created_by' => $this->request['created_by'],
                ]);

                $this->request['amount'] += $tax['amount'];

                $sort_order++;
            }
        }

        //document_tax
        $d_tax_ids = $this->request['document_total_tax'];
        if (is_array($this->request['document_total_tax'])) {
            $d_tax_ids = array_filter($this->request['document_total_tax'], function ($item) {
                return !empty($item['tax_id']);
            });
        }

        if (!empty($d_tax_ids)) {

            foreach ($d_tax_ids as $d_tax) {
                DocumentTotal::create([
                    'company_id' => $this->document->company_id,
                    'type' => $this->document->type,
                    'document_id' => $this->document->id,
                    'code' => 'document_tax',
                    'name' => optional(Tax::find($d_tax['tax_id']))->name,
                    'amount' => $d_tax['price'],
                    'sort_order' => $sort_order,
                    'created_from' => $this->request['created_from'],
                    'created_by' => $this->request['created_by'],
                ]);
                $this->request['amount'] += $d_tax['price'];
                $sort_order++;
            }
        }


        if (!empty($this->request['tip'])) {

            DocumentTotal::create([
                'company_id' => $this->document->company_id,
                'type' => $this->document->type,
                'document_id' => $this->document->id,
                'code' => 'tip',
                'name' => 'invoices.tip',
                'amount' => round($this->request['tip'], $precision),
                'sort_order' => $sort_order,
                'created_from' => $this->request['created_from'],
                'created_by' => $this->request['created_by'],
            ]);
            $this->request['amount'] += round($this->request['tip'], $precision);
            $sort_order++;
        }
        if (!empty($this->request['service_charge'])) {

            DocumentTotal::create([
                'company_id' => $this->document->company_id,
                'type' => $this->document->type,
                'document_id' => $this->document->id,
                'code' => 'service_charge',
                'name' => 'invoices.service_charge',
                'amount' => round($this->request['service_charge'], $precision),
                'sort_order' => $sort_order,
                'created_from' => $this->request['created_from'],
                'created_by' => $this->request['created_by'],
            ]);
            $this->request['amount'] += round($this->request['service_charge'], $precision);
            $sort_order++;
        }
        if (!empty($this->request['delivery_cost'])) {

            DocumentTotal::create([
                'company_id' => $this->document->company_id,
                'type' => $this->document->type,
                'document_id' => $this->document->id,
                'code' => 'delivery_cost',
                'name' => 'invoices.delivery_cost',
                'amount' => round($this->request['delivery_cost'], $precision),
                'sort_order' => $sort_order,
                'created_from' => $this->request['created_from'],
                'created_by' => $this->request['created_by'],
            ]);
            $this->request['amount'] += round($this->request['delivery_cost'], $precision);
            $sort_order++;
        }

        // Add extra totals, i.e. shipping fee
        if (!empty($this->request['totals'])) {
            foreach ($this->request['totals'] as $total) {
                $total['company_id'] = $this->document->company_id;
                $total['type'] = $this->document->type;
                $total['document_id'] = $this->document->id;
                $total['sort_order'] = $sort_order;
                $total['created_from'] = $this->request['created_from'];
                $total['created_by'] = $this->request['created_by'];

                if (empty($total['code'])) {
                    $total['code'] = 'extra';
                }

                $total['amount'] = round(abs($total['amount']), $precision);

                DocumentTotal::create($total);

                if (empty($total['operator']) || ($total['operator'] == 'addition')) {
                    $this->request['amount'] += $total['amount'];
                } else {
                    // subtraction
                    $this->request['amount'] -= $total['amount'];
                }

                $sort_order++;
            }
        }

        $this->request['amount'] = round($this->request['amount'], $precision);

        // Add total
        $existingDocumentTotal = DocumentTotal::where('company_id', $this->document->company_id)
            ->where('type', $this->document->type)
            ->where('document_id', $this->document->id)
            ->where('code', 'total')
            ->where('name', 'invoices.total')
            ->first();

        if ($existingDocumentTotal) {
            $existingDocumentTotal->amount += $this->request['amount'];
            $existingDocumentTotal->save();
            $this->document->amount += $this->request['amount'];
            $this->document->save();
        } else {
            DocumentTotal::create([
                'company_id' => $this->document->company_id,
                'type' => $this->document->type,
                'document_id' => $this->document->id,
                'code' => 'total',
                'name' => 'invoices.total',
                'amount' => $this->request['amount'],
                'sort_order' => $sort_order,
                'created_from' => $this->request['created_from'],
                'created_by' => $this->request['created_by'],
            ]);
        }
    }

    protected function createItems(): array
    {
        $sub_total = $actual_total = $discount_amount = $discount_amount_total = 0;

        $taxes = [];

        if (empty($this->request['items'])) {
            return [$sub_total, $actual_total, $discount_amount_total, $taxes];
        }

        if (!empty($this->request['discount']) && $this->request['discount_type'] !== 'percentage') {
            $for_fixed_discount = $this->fixedDiscountCalculate();
        }
        foreach ((array) $this->request['items'] as $key => $item) {
            $item['global_discount'] = 0;
            $inclusive_tax_rate = 0;

            if (!empty($this->request['discount'])) {
                if (isset($for_fixed_discount)) {
                    $item['global_discount'] = ($for_fixed_discount[$key] / ($for_fixed_discount['total'] / 100)) * ($this->request['discount'] / 100);
                    $item['global_discount_type'] = '';
                } else {
                    $item['global_discount'] = $this->request['discount'];
                    $item['global_discount_type'] = $this->request['discount_type'];
                }
            }

            if (isset($item['tax_ids']) && !empty($item['tax_ids'])) {
                foreach ((array) $item['tax_ids'] as $tax_id) {
                    $tax = Tax::find($tax_id);
                    if ($tax && $tax->type == "inclusive") {
                        $inclusive_tax_rate += $tax->rate;
                    }
                }
            }


            $item['created_from'] = $this->request['created_from'];
            $item['created_by'] = $this->request['created_by'];

            if (empty($item['item_id'])) {
                $new_item_request = [
                    'company_id' => $this->request['company_id'],
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'sale_price' => $item['price'],
                    'purchase_price' => $item['price'],
                    'created_from' => $item['created_from'],
                    'created_by' => $item['created_by'],
                    'enabled' => '1',
                ];

                if (!empty($item['tax_ids'])) {
                    $new_item_request['tax_ids'] = $item['tax_ids'];
                }

                $new_item = $this->dispatch(new CreateItem($new_item_request));

                $item['item_id'] = $new_item->id;
            }

            if (!empty($this->request['totals'])) {
                $shipping_amount = 0;
                foreach ($this->request['totals'] as $total) {
                    $shipping_amount += $total['amount'];
                }

                $item['shipping'] = $shipping_amount;
            }

            $document_item = $this->dispatch(new CreateDocumentItem($this->document, $item));

            $item_amount = (float) $item['price'] * (float) $item['quantity'];

            if ($this->document->type != "credit-note") {
                $item_amount = $item_amount / (1 + $inclusive_tax_rate / 100);
            }
            if (isset(($item['sub_items_price']))) {
                $item_amount += $item['sub_items_price'] * $item['quantity'];
            }

            if (isset($item['components']) && !empty($item['components'])) {
                foreach ($item['components'] as $component) {
                    $component['quantity'] = $component['quantity'] * $item['quantity'];
                    $this->updateComponentStock($component, $document_item);
                }
            }

            if (isset(($item['item_modifiers_ids']))) {
                $modifiers = ($item['item_modifiers_ids']);
                foreach ($modifiers as $modifier) {
                    $item_amount += ($modifier['price'] * $modifier['quantity']) * $item['quantity'];
                }
            }

            $discount_amount = 0;

            if (!empty($item['discount'])) {
                if ($item['discount_type'] === 'percentage') {
                    $discount_amount = ($item_amount * ($item['discount'] / 100));
                } else {
                    $discount_amount = $item['discount'];
                }
            }

            // Calculate totals
            $sub_total += $item_amount;
            $actual_total += $document_item->total;

            $discount_amount_total += $discount_amount;

            if ($this->document->status == "pending") {
                $warehouse_id = InventoryDocumentItem::where('document_id', $this->document->id)
                    ->where('document_item_id', $document_item->id)
                    ->value('warehouse_id');

                $inventory_item = InventoryItem::where('warehouse_id', $warehouse_id)
                    ->where('item_id', $item['item_id'])
                    ->first();

                if (!empty($inventory_item)) {
                    $inventory_item->reserved_stock += $item['quantity'];
                    $inventory_item->opening_stock -= $item['quantity'];
                    $inventory_item->save();
                }
            }
            // if ($this->request->type == 'bill' && $this->request->status == 'draft') {
            //     $warehouse_id = InventoryDocumentItem::where('document_id', $this->document->id)
            //         ->where('document_item_id', $document_item->id)
            //         ->value('warehouse_id');

            //     $inventory_item = InventoryItem::where('warehouse_id', $warehouse_id)
            //         ->where('item_id', $item['item_id'])
            //         ->first();

            //     if (!empty($inventory_item)) {
            //         $inventory_item->reserved_stock = 0;
            //         $inventory_item->opening_stock = 0;
            //         $inventory_item->save();
            //     }
            // }

            if (!$document_item->item_taxes) {
                continue;
            }

            // Set taxes
            foreach ((array) $document_item->item_taxes as $item_tax) {
                if (array_key_exists($item_tax['tax_id'], $taxes)) {
                    $taxes[$item_tax['tax_id']]['amount'] += $item_tax['amount'];
                } else {
                    $taxes[$item_tax['tax_id']] = [
                        'name' => $item_tax['name'],
                        'amount' => $item_tax['amount'],
                    ];
                }
            }
        }

        return [$sub_total, $actual_total, $discount_amount_total, $taxes];
    }

    public function fixedDiscountCalculate()
    {
        $total = 0;

        foreach ((array) $this->request['items'] as $item) {
            $sub = (float) $item['price'] * (float) $item['quantity'];

            if (isset(($item['sub_items_price']))) {
                $sub += $item['sub_items_price'] * $item['quantity'];
            }

            if (!empty($this->request['discount'])) {
                if (isset($item['discount']) && isset($item['discount_type'])) {
                    if ($item['discount_type'] === 'percentage') {
                        $sub -= ($sub * ($item['discount'] / 100));
                    } else {
                        $sub -= $item['discount'];
                    }
                }
            }

            $total += $sub;
            $item_total[] = $sub;
        }

        $item_total['total'] = $total;

        return $item_total;
    }

    public function updateComponentStock($component, $document_item)
    {
        if ($component['quantity'] > 0) {
            $user = user();

            if (!$user) {
                $company = CommonCompany::find($this->request->company_id);

                $user = $company->users()->first();
            }
            $warehouse_id = InventoryDocumentItem::where('document_id', $this->document->id)
                ->where('document_item_id', $document_item->id)
                ->value('warehouse_id');

            $inventory_item = InventoryItem::where('warehouse_id', $warehouse_id)
                ->where('item_id', $component['item_id'])
                ->first();

            if (!$inventory_item) {
                return;
            }

            $inventory_item->opening_stock -= (float) $component['quantity'];


            $inventory_item->save();

            $history_data = [
                'company_id' => $document_item->company_id,
                'user_id' => $user->id ?? $document_item->created_by,
                'item_id' => $component['item_id'],
                'type_id' => $document_item->id,
                'type_type' => get_class($document_item),
                'warehouse_id'  => !empty($warehouse_id) ? $warehouse_id : setting('inventory.default.warehouse'),
                'quantity' => $component['quantity'],
            ];

            $this->ajaxDispatch(new CreateHistory($history_data));
        }
    }
}
