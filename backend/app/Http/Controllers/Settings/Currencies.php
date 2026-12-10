<?php

namespace App\Http\Controllers\Settings;

use Akaunting\Money\Currency as MoneyCurrency;
use App\Abstracts\Http\Controller;
use App\Http\Requests\Setting\Currency as Request;
use App\Jobs\Setting\CreateCurrency;
use App\Jobs\Setting\DeleteCurrency;
use App\Jobs\Setting\UpdateCurrency;
use App\Jobs\Setting\UpdateOrCreateCurrencyRates;
use App\Models\Setting\Currency;
use Exception;
use Illuminate\Http\Request as HttpRequest;

class Currencies extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $currencies = Currency::collect();

        return $this->response('settings.currencies.index', compact('currencies'));
    }

    /**
     * Show the form for viewing the specified resource.
     *
     * @return Response
     */
    public function show()
    {
        return redirect()->route('currencies.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        // Get current currencies
        $current = Currency::pluck('code')->toArray();

        // Prepare codes
        $codes = [];
        $currencies = MoneyCurrency::getCurrencies();

        foreach ($currencies as $key => $item) {
            // Don't show if already available
            if (in_array($key, $current)) {
                continue;
            }

            $codes[$key] = $key;
        }

        $precisions = (object) [
            '0' => '0',
            '1' => '1',
            '2' => '2',
            '3' => '3',
            '4' => '4',
        ];

        return view('settings.currencies.create', compact('codes', 'precisions'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  Request  $request
     *
     * @return Response
     */
    public function store(Request $request)
    {
        $response = $this->ajaxDispatch(new CreateCurrency($request));

        if ($response['success']) {
            $response['redirect'] = route('currencies.index');

            $message = trans('messages.success.added', ['type' => trans_choice('general.currencies', 1)]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('currencies.create');

            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  Currency  $currency
     *
     * @return Response
     */
    public function edit(Currency $currency)
    {
        // Get current currencies
        $current = Currency::pluck('code')->toArray();

        // Prepare codes
        $codes = [];
        $currencies = MoneyCurrency::getCurrencies();

        foreach ($currencies as $key => $item) {
            // Don't show if already available
            if (($key != $currency->code) && in_array($key, $current)) {
                continue;
            }

            $codes[$key] = $key;
        }

        // Set default currency
        $currency->default_currency = ($currency->code == setting('default.currency')) ? 1 : 0;

        $precisions = (object) [
            '0' => '0',
            '1' => '1',
            '2' => '2',
            '3' => '3',
            '4' => '4',
        ];

        return view('settings.currencies.edit', compact('currency', 'codes', 'precisions'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  Currency $currency
     * @param  Request $request
     *
     * @return Response
     */
    public function update(Currency $currency, Request $request)
    {
        $response = $this->ajaxDispatch(new UpdateCurrency($currency, $request));

        if ($response['success']) {
            $response['redirect'] = route('currencies.index');

            $message = trans('messages.success.updated', ['type' => $currency->name]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('currencies.edit', $currency->id);

            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    /**
     * Enable the specified resource.
     *
     * @param  Currency $currency
     *
     * @return Response
     */
    public function enable(Currency $currency)
    {
        $response = $this->ajaxDispatch(new UpdateCurrency($currency, request()->merge(['enabled' => 1])));

        if ($response['success']) {
            $response['message'] = trans('messages.success.enabled', ['type' => $currency->name]);
        }

        return response()->json($response);
    }

    /**
     * Disable the specified resource.
     *
     * @param  Currency $currency
     *
     * @return Response
     */
    public function disable(Currency $currency)
    {
        $response = $this->ajaxDispatch(new UpdateCurrency($currency, request()->merge(['enabled' => 0])));

        if ($response['success']) {
            $response['message'] = trans('messages.success.disabled', ['type' => $currency->name]);
        }

        return response()->json($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  Currency $currency
     *
     * @return Response
     */
    public function destroy(Currency $currency)
    {
        $response = $this->ajaxDispatch(new DeleteCurrency($currency));

        $response['redirect'] = route('currencies.index');

        if ($response['success']) {
            $message = trans('messages.success.deleted', ['type' => $currency->name]);

            flash($message)->success();
        } else {
            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    public function config()
    {
        $json = new \stdClass();

        $code = request('code');

        $currencies = Currency::all()->pluck('rate', 'code');

        if ($code) {
            $currency = config('money.' . $code);

            $currency['rate'] = isset($currencies[$code]) ? $currencies[$code] : null;
            $currency['symbol_first'] = $currency['symbol_first'] ? 1 : 0;

            $json = (object) $currency;
        }

        return response()->json($json);
    }

     /**
     * Show the form for viewing the live currencies rates resource.
     *
     * @return Response
     */
    public function liveCurrencyRates()
    {
        $otherCurrencyRates = $this->getOtherCurrencyRates();

        return view('settings.currencies.show', compact('otherCurrencyRates'));
    }

    /**
     * get live currencies rates from third party app.exchangerate-api.
     *
     * @param $default_currency
     */
    public function getCurrencyRates($default_currency)
    {
        $client = new \GuzzleHttp\Client();

        $req_url = 'https://v6.exchangerate-api.com/v6/'.env('LIVECURRECNY_API_KEY').'/'.'latest/'. $default_currency;

        try {
            $response = $client->get($req_url);

            $response_json = $response->getBody()->getContents();

            if (!empty($response_json)) {
                $response_data = json_decode($response_json, true);

                if ('success' === $response_data['result']) {
                    return $response_data['conversion_rates'];
                }
            }
        } catch (Exception $e) {
            flash($e->getMessage())->error()->important();
        }
    }

    /**
     * store and update based on company id the live currencies rates resource in storage.
     *
     * @param  HttpRequest $request
     *
     * @return Response
     */
    public function storeLiveCurrencyRates(HttpRequest $request)
    {
        $request['otherCurrencyRates'] = $this->getOtherCurrencyRates();

        $response = $this->ajaxDispatch(new UpdateOrCreateCurrencyRates($request));

        if ($response['success']) {
            $response['redirect'] = route('currencies.liveCurrency.rate.show');

            $message = trans('messages.success.updated', ['type' => trans('general.currency_rates')]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('currencies.liveCurrency.rate.show', trans('general.currency_rates'));

            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    /**
     * get the other currencies rate by auth company without default currency from third party endpoint.
     *
     *
     * @return Array
     */
    public function getOtherCurrencyRates()
    {
        $currencies = Currency::enabled()->pluck('code')->toArray();

        $otherCurrencies = array_filter(array_values(array_unique($currencies)), function ($value) {
            return $value !== setting('default.currency');
        });

        $currencyRates = $this->getCurrencyRates(setting('default.currency')) ?? [];

        $otherCurrencyRates = array_intersect_key($currencyRates, array_flip($otherCurrencies));

        return $otherCurrencyRates;
    }
}
