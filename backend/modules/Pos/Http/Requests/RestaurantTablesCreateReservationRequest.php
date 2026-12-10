<?php

namespace Modules\Pos\Http\Requests;

use App\Abstracts\Http\FormRequest;
use App\Rules\DayOfWeekRule;
use Illuminate\Validation\Rule;

class RestaurantTablesCreateReservationRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'table_id' => 'required|exists:restaurant_tables,id',
            'start_time' => 'required|date_format:Y-m-d H:i',
            'estimated_waiting_time' => 'required|numeric'
        ];
    }
}
