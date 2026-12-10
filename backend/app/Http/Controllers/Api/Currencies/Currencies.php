<?php

namespace App\Http\Controllers\Api\Currencies;

use App\Abstracts\Http\ApiController;
use App\Http\Requests\Setting\Currency as Request;
use App\Http\Resources\Setting\Currency as Resource;
use App\Jobs\Setting\CreateCurrency;
use App\Jobs\Setting\DeleteCurrency;
use App\Jobs\Setting\UpdateCurrency;
use App\Models\Setting\Currency;

/**
 * @group Currencies management
 *
 * APIs for managing Currencies
 */

class Currencies extends ApiController
{
    /**
     * Display a listing of the resource.
     *@return Response
     *
     */
    public function index()
    {
        $currencies = Currency::enabled()->paginate();

        return $this->respond($currencies, 'Currencies retrieved successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int|string  $id
     * @return Response
     *
     */
    public function show($id)
    {
        // Check if we're querying by id or code
        if (is_numeric($id)) {
            $currency = Currency::find($id);
        } else {
            $currency = Currency::where('code', $id)->first();
        }

        if (! $currency instanceof Currency) {
            return $this->respondWithError(404, trans('currencies.no_currency'), 404);
        }

        return $this->respond($currency, 'Currency retrieved successfully.');
    }


}
