<?php

namespace Modules\Warehouse\Http\Requests;

use App\Abstracts\Http\FormRequest;

class CreateFulfillmentRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'document_id' => 'required|exists:documents,id',
            'warehouse' => 'required|exists:inventory_warehouses,id',
            'assigned_user_id' => 'nullable|exists:users,id',
            'prepare_date' => 'nullable|date',
            'name' => 'nullable|string'
        ];
    }
}
