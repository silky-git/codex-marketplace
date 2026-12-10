<?php

namespace Modules\Inventory\Http\Requests;

use App\Abstracts\Http\FormRequest;

class QualityMeasuresRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'code' => 'required|unique:quality_measures',
            'result' => 'required|boolean',
            'item_id' => 'required|exists:items,id',
            'batch_id' => 'nullable|exists:inventory_item_batches,id',
            'note' => 'nullable',
        ];
    }
}
