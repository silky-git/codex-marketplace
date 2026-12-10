<?php

namespace App\Jobs\Document;

use App\Abstracts\Job;
use App\Interfaces\Job\HasOwner;
use App\Interfaces\Job\HasSource;
use App\Interfaces\Job\ShouldCreate;
use App\Models\Common\Item;
use App\Models\Document\Document;
use App\Models\Document\DocumentItem;
use App\Models\Document\DocumentItemTax;
use App\Models\Setting\Tax;
use Illuminate\Support\Str;
use Modules\Inventory\Jobs\Modifiers\CreateDocumentModifiers;
use Modules\Inventory\Models\DocumentModifiers;

class CreateDocumentItem extends Job implements HasOwner, HasSource, ShouldCreate
{
    protected $document;

    protected $request;

    public function __construct(Document $document, $request)
    {
        $this->document = $document;
        $this->request = $request;

        parent::__construct($document, $request);
    }

    public function handle(): DocumentItem
    {
        $item_id = !empty($this->request['item_id']) ? $this->request['item_id'] : 0;
        $precision = config('money.' . $this->document->currency_code . '.precision');

        $item_amount = (float) $this->request['price'] * (float) $this->request['quantity'];

        $item_discounted_amount = $item_amount;

        // Apply line discount to amount
        if (!empty($this->request['discount'])) {
            if ($this->request['discount_type'] === 'percentage') {
                $item_discounted_amount -= ($item_amount * ($this->request['discount'] / 100));
            } else {
                $item_discounted_amount -= $this->request['discount'];
            }
        }

        // Apply total discount to amount
        if (!empty($this->request['global_discount'])) {
            if ($this->request['global_discount_type'] === 'percentage') {
                $item_discounted_amount -= $item_discounted_amount * ($this->request['global_discount'] / 100);
            } else {
                $item_discounted_amount -= $this->request['global_discount'];
            }
        }

        $tax_amount = 0;
        $item_tax_total = 0;
        $actual_price_item = $item_amount = $item_discounted_amount;

        $item_taxes = [];
        $doc_parms = [
            'company_id'    => $this->document->company_id,
            'type'          => $this->document->type,
            'document_id'   => $this->document->id,
        ];

        if (!empty($this->request['tax_ids'])) {
            // New variables by tax type & tax sorting
            foreach ((array) $this->request['tax_ids'] as $tax_id) {
                $tax = Tax::find($tax_id);

                if ($this->document->created_from == 'salla::ui') {
                    $tax = Tax::where('company_id', $this->document->company_id)->where('id', $tax_id)->first();
                }

                ${$tax->type . 's'}[] = $tax;

                if ($tax->type == "inclusive" && $this->document->type != "credit-note") {
                    $this->request['price'] = $this->request['price'] / (1 + $tax->rate / 100);
                }
            }

            if (isset($inclusives)) {
                foreach ($inclusives as $inclusive) {
                    if ($this->document->type != "credit-note") {
                        $tax_amount = $item_discounted_amount - ($item_discounted_amount / (1 + $inclusive->rate / 100));
                        $item_taxes[] = $doc_parms + [
                            'tax_id' => $inclusive->id,
                            'name' => $inclusive->name,
                            'amount' => $tax_amount,
                        ];

                        $item_tax_total += $tax_amount;
                    } elseif ($this->document->type == "credit-note") {
                        $tax_amount =  ($item_discounted_amount * ($inclusive->rate / 100));
                        $item_taxes[] = $doc_parms + [
                            'tax_id' => $inclusive->id,
                            'name' => $inclusive->name,
                            'amount' => $tax_amount,
                        ];

                        $item_tax_total += $tax_amount;
                    }
                }
                if ($this->document->type != "credit-note") {
                    $actual_price_item = $item_discounted_amount - $item_tax_total;
                }
            }

            if (isset($fixeds)) {
                foreach ($fixeds as $tax) {
                    $tax_amount = $tax->rate * (float) $this->request['quantity'];

                    $item_taxes[] = $doc_parms + [
                        'tax_id' => $tax->id,
                        'name' => $tax->name,
                        'amount' => $tax_amount,
                    ];

                    $item_tax_total += $tax_amount;
                    $item_amount += $tax_amount;
                }
            }

            if (isset($normals)) {
                foreach ($normals as $tax) {
                    if (isset($this->request['shipping'])) {
                        $actual_price_item += $this->request['shipping'];
                    }

                    $tax_amount = $actual_price_item * ($tax->rate / 100);

                    $item_taxes[] = $doc_parms + [
                        'tax_id' => $tax->id,
                        'name' => $tax->name,
                        'amount' => $tax_amount,
                    ];

                    $item_tax_total += $tax_amount;
                    $item_amount += $tax_amount;
                }
            }

            if (isset($withholdings)) {
                foreach ($withholdings as $tax) {
                    $tax_amount = - ($actual_price_item * ($tax->rate / 100));

                    $item_taxes[] = $doc_parms + [
                        'tax_id' => $tax->id,
                        'name' => $tax->name,
                        'amount' => $tax_amount,
                    ];

                    $item_tax_total += $tax_amount;
                    $item_amount += $tax_amount;
                }
            }

            if (isset($compounds)) {
                foreach ($compounds as $compound) {
                    $tax_amount = ($item_amount / 100) * $compound->rate;

                    $item_taxes[] = $doc_parms + [
                        'tax_id' => $compound->id,
                        'name' => $compound->name,
                        'amount' => $tax_amount,
                    ];

                    $item_tax_total += $tax_amount;
                }
            }
        }

        if (isset($this->request['shipping'])) {
            $actual_price_item -= $this->request['shipping'];
        }
        if (isset(($this->request['sub_items_price']))) {
            $actual_price_item += $this->request['sub_items_price'] * $this->request['quantity'];
        }
        if (isset(($this->request['item_modifiers_ids']))) {
            $modifiers = ($this->request['item_modifiers_ids']);
            $discount_rate = $this->request['global_discount'] ? ($this->request['global_discount'] / 100) : 1;

            foreach ($modifiers as $modifier) {
                $actual_price_item += (($modifier['price'] * $modifier['quantity']) * $discount_rate) * $this->request['quantity'];
                $this->request['price'] = $actual_price_item / $this->request['quantity'];
                if (isset($modifier['taxes'])) {
                    foreach ($modifier['taxes'] as $modifier_tax) {
                        $tax_amount = (($modifier_tax['rate'] / 100) * (($modifier['price'] * $discount_rate)) * $modifier['quantity']) * $this->request['quantity'];
                        $item_taxes[] = $doc_parms + [
                            'tax_id' => $modifier_tax['id'],
                            'name' => $modifier_tax['name'],
                            'amount' => $tax_amount,
                        ];
                        $item_tax_total += $tax_amount;
                    }
                }
            }
        }

        $this->request['company_id'] = $this->document->company_id;
        $this->request['type'] = $this->document->type;
        $this->request['document_id'] = $this->document->id;
        $this->request['item_id'] = $item_id;
        $name = $this->request['name'] ?? null;
        // \Log::info("Name",)

        if (!is_array($name)) {
            $item = $this->getItemById($item_id);

            $name = $item
                ? $item->getTranslations('name')
                : [
                    'en-GB' => $name ?? '',
                    'ar-SA' => $name ?? '',
                ];
        }

        // $this->request['name'] = $name;
        $this->request['description'] = !empty($this->request['description']) ? $this->request['description'] : '';
        $this->request['quantity'] = (float) $this->request['quantity'];
        $this->request['price'] = isset($this->request['sub_items_price']) ? round($this->request['price'] + $this->request['sub_items_price'], $precision) : round($this->request['price'], $precision);
        $this->request['tax'] = round($item_tax_total, $precision);
        $this->request['discount_type'] = !empty($this->request['discount_type']) ? $this->request['discount_type'] : 'percentage';
        $this->request['discount_rate'] = !empty($this->request['discount']) ? $this->request['discount'] : 0;
        $this->request['total'] = round($actual_price_item, $precision);
        $this->request['created_from'] = $this->request['created_from'];
        $this->request['created_by'] = $this->request['created_by'];
        $this->request['item_type'] = isset($this->request['item_type']) ? $this->request['item_type'] : "item";
        $this->request['status'] = isset($this->request['status']) ? $this->request['status'] : null;
        $document_item = new DocumentItem();
        $document_item->fill($this->request);
        \Log::info("Item name before saving: " . json_encode($name));
        $document_item->setTranslations('name', $name);
        $document_item->save();

        if (isset($this->request['item_modifiers_ids'])) {
            $this->request['document_item_id'] = $document_item->id;
            foreach ($this->request['item_modifiers_ids'] as $modifier) {
                $modifier['discount'] = ($modifier['price']) - ($modifier['price'] * $discount_rate);
                $modifier['price'] = $modifier['price'] * $discount_rate;

                $this->ajaxDispatch(new CreateDocumentModifiers($this->request, $modifier));
            }
        }

        $document_item->item_taxes = false;
        $document_item->inclusives = false;
        $document_item->compounds = false;

        if (!empty($item_taxes)) {
            $document_item->item_taxes = $item_taxes;
            $document_item->inclusives = $inclusives ?? null;
            $document_item->compounds = $compounds ?? null;

            foreach ($item_taxes as $item_tax) {
                $item_tax['document_item_id'] = $document_item->id;
                $item_tax['amount'] = round(abs($item_tax['amount']), $precision);
                $item_tax['created_from'] = $this->request['created_from'];
                $item_tax['created_by'] = $this->request['created_by'];

                DocumentItemTax::create($item_tax);
            }
        }

        return $document_item;
    }

    private function getItemById($itemId = null)
    {
        $item = Item::withoutGlobalScopes()->find($itemId);

        return !empty($item) ? $item : null;
    }
}
