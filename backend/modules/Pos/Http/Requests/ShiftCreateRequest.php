<?php

namespace Modules\Pos\Http\Requests;

use App\Abstracts\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Inventory\Models\Warehouse;

class ShiftCreateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'warehouse_id'          =>      ['required', Rule::exists(Warehouse::class, 'id')->where('company_id', company_id())],
            'amount'                =>      'required|numeric|min:0',
        ];
    }
}
