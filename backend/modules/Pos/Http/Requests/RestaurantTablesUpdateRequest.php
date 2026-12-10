<?php

namespace Modules\Pos\Http\Requests;

use App\Abstracts\Http\FormRequest;
use Illuminate\Validation\Rule;

class RestaurantTablesUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'customer_name'              =>  'sometimes',
            'floor_id'                   =>  'sometimes|exists:restaurant_floors,id',
            'code'                       =>  ['required', Rule::unique('restaurant_tables')->where(function ($query) {
                return $query->where('code', $this->code)->where('company_id', company()->id)->where('id', '!=', $this->route('restaurant_table'));
            })],
            'no_of_chair'                =>  'required',
            'reservation_time'           =>  'sometimes',
            'reservation_date'           =>  'sometimes',
        ];
    }
}
