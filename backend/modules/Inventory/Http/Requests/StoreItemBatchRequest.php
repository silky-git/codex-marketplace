<?php

namespace Modules\Inventory\Http\Requests;

use Illuminate\Validation\Rule;
use Modules\Inventory\Models\Warehouse;
use App\Abstracts\Http\FormRequest as Request;

class StoreItemBatchRequest extends Request
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $unit = $barcode = $sale_price = $purchase_price = $expire_date = $production_date = 'nullable';
        $request = $this->request->all();

        $company_id = $request['company_id'] ?? company_id();

        // Check if store or update
        if ($this->getMethod() == 'PATCH') {
            $id = $this->item->getAttribute('id');
        } else {
            $id = null;
        }

        if (!empty($request['expire_date']) && !empty($request['production_date'])) {
            $expire_date = 'date|after:production_date';
            $production_date = 'date';
        }

        if (!empty($request['barcode'])) {
            $barcode_unique = 'unique:inventory_items,NULL,' . $id . ',item_id,company_id,' . $company_id . ',deleted_at,NULL';
        }

        if ($this->request->has('sale_information') && $request['sale_information'] == 'true') {
            $sale_price = 'required';
        }

        if ($this->request->has('purchase_information') && $request['purchase_information'] == 'true') {
            $purchase_price = 'required';
        }

        return [
            'sale_price' => $sale_price . '|regex:/^(?=.*?[0-9])[0-9.,]+$/',
            'purchase_price' => $purchase_price . '|regex:/^(?=.*?[0-9])[0-9.,]+$/',
            'unit' => $unit,
            'barcode' => $barcode,
            'batch_number' => 'unique:inventory_item_batches,number|required',
            'expire_date' => $expire_date,
            'production_date' => $production_date,
            'item_id' => 'required',
            'unit' => 'required|string',
        ];
    }

    public function messages()
    {
        return [
            'expire_date.after' => trans('inventory::general.expired_after_production_date'),
        ];
    }

    public function getWarehouseList()
    {
        return Warehouse::enabled()->pluck("id")->toArray();
    }
}
