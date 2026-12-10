<?php

namespace Modules\Pos\Http\Requests;

use Illuminate\Validation\Rule;
use App\Abstracts\Http\FormRequest;

class RestaurantTablesRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'no_of_chair'                =>  'required',
            'floor_id'                   =>  'required|exists:restaurant_floors,id',
            'code'                       =>  ['required', Rule::unique('restaurant_tables')->where(function ($query) {
                return $query->where('code', $this->code)->where('company_id', company()->id);
            })],
        ];
    }

    public function attributes()
    {
        return [
            'no_of_chair' => 'number of chairs',
            'floor_id' => 'floor',
            'code' => 'Name',
        ];
    }
}
