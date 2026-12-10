<?php

namespace Modules\Pos\Http\Requests;

use Modules\Pos\Models\Order;
use Illuminate\Validation\Rule;
use App\Abstracts\Http\FormRequest;
use Modules\CreditDebitNotes\Models\CreditNote;

class CreateSellReturnRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [];
        $rules = [
            "order_number" =>  ['required', 'string', Rule::exists('documents', 'document_number')
                ->where(function ($query) {
                    $query->where('type', Order::TYPE);
                })],
            'items' => 'required|array'
        ];


        $items = $this->request->all('items');

        if (!empty($items)) {
            $order = Order::where("document_number", $this->order_number)->first();
            $return_items = $this->return_items();
            if (!empty($order)) {
                $order->items->map(function ($item) use (&$return_items) {
                    if (isset($return_items[$item->item_id]["quantity"])) {
                        $item->quantity = max($item->quantity - array_sum($return_items[$item->item_id]["quantity"]), 0);
                    }
                    return $item;
                });
            }


            $item_ids = $order->items->pluck('quantity', 'item_id')->toArray();
            foreach ($items as $key => $val) {
                $qty = $item_ids[$val["item_id"]] ?? 0;
                $rules['items.' . $key . '.item_id'] = ['required', 'numeric', Rule::in(array_keys($item_ids))];
                $rules['items.' . $key . '.quantity'] = ['required', 'numeric', "max:" . $qty . ""];
            }
        }


        return $rules;
    }

    public function return_items()
    {
        $refundOrder = CreditNote::with('items')->where("order_number", $this->order_number)->get()->toArray();
        $return = [];

        if (!empty($refundOrder)) {
            foreach ($refundOrder as $key => $value) {
                foreach ($value['items'] as $key => $item) {
                    $return[$item['item_id']]["quantity"][] = $item['quantity'];
                }
            }
        }

        return $return;

        # code...
    }
}
