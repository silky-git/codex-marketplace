<?php

namespace Modules\Warehouse\Http\Requests;

use App\Abstracts\Http\FormRequest;

class UpdatePickingFulfillmentRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'items' => 'required|array',
            'items.*.id' => 'required|exists:document_fulfillment_items,id',
            'items.*.quantity' => 'required|integer',
            'items.*.picked_quantity' => 'required|integer',
            'items.*.issue' => 'nullable|in:true,false',
            'items.*.issue_note' => 'nullable|string',
            'comments' => 'nullable|array',
            'comments.*.comment' => 'required|string',
            'comments.*.commented_by' => 'required|integer',
        ];
    }
}
