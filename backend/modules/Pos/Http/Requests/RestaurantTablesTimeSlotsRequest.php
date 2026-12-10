<?php

namespace Modules\Pos\Http\Requests;

use App\Abstracts\Http\FormRequest;
use App\Rules\DayOfWeekRule;
use Illuminate\Validation\Rule;

class RestaurantTablesTimeSlotsRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'date' => 'required|date_format:Y-m-d',
        ];
    }
}
