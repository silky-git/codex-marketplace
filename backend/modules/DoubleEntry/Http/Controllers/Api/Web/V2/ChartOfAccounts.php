<?php

namespace Modules\DoubleEntry\Http\Controllers\Api\Web\V2;

use App\Traits\Uploads;
use App\Traits\ApiResponse;
use Illuminate\Pipeline\Pipeline;
use App\Abstracts\Http\Controller;
use Modules\DoubleEntry\Models\Type;
use Modules\DoubleEntry\Models\Account;
use Modules\DoubleEntry\Models\DEClass;
use Modules\DoubleEntry\Traits\Accounts;
use Modules\DoubleEntry\Exports\COA as Export;
use Modules\DoubleEntry\Imports\COA as Import;
use Modules\DoubleEntry\Jobs\Account\CreateAccount;
use Modules\DoubleEntry\Jobs\Account\DeleteAccount;
use Modules\DoubleEntry\Jobs\Account\UpdateAccount;
use App\Http\Requests\Common\Import as ImportRequest;
use Modules\DoubleEntry\Http\Requests\Api\Web\V2\Account as Request;
use Modules\DoubleEntry\Http\Resources\Web\V2\TypeResource;
use Modules\DoubleEntry\Http\Resources\Web\V2\AccountResource;
use Modules\DoubleEntry\Http\Resources\Web\V2\DEClassResource;
use Modules\DoubleEntry\Http\Controllers\Api\Actions\ChartOfAccounts\GetChartOfAccountsHandler;
use Modules\DoubleEntry\Http\Controllers\Api\Actions\ChartOfAccounts\GetChartOfAccountsFormDataHandler;

class ChartOfAccounts extends Controller
{
    use Accounts, Uploads, ApiResponse;

    protected $pipeline;

    public function __construct(
        Pipeline $pipeline
    ) {
        $this->pipeline = $pipeline;
    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {

        $coa = (new GetChartOfAccountsHandler())->get();
        return $this->successResponse($coa);
    }


    /**
     * Retrieve the data required for creating company settings.
     *
     * @return JsonResource
     */
    public function creationData()
    {
        $request = [];
        return $this->successResponse($this->pipeline->send($request)->through([
            GetChartOfAccountsFormDataHandler::class,
        ])->thenReturn());
    }



    public function show(string $type, int $id)
    {
        $typeLower = strtolower($type);

        $model = match ($typeLower) {
            'account' => Account::with('type', 'declass')->findOrFail($id),
            'type'    => Type::with('declass')->findOrFail($id),
            'class'   => DEClass::findOrFail($id),
            default   => null,
        };

        return match ($typeLower) {
            'account' => $this->successResponse(new AccountResource($model)),
            'type'    => $this->successResponse(new TypeResource($model)),
            'class'   => $this->successResponse(new DEClassResource($model)),
        };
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
        $validated = $request->validated();

        if ($validated['resource'] === 'account') {

            $account = $this->dispatch(new CreateAccount($request->only(
                'name',
                'code',
                'type_id',
                'is_sub_account',
                'account_id',
                'enabled',
                'company_id',
                'description',
            )));

            return $this->successResponse(new AccountResource($account));
        } elseif ($validated['resource'] === 'type') {
            $type = Type::create($request->only('name', 'class_id'));
            return $this->successResponse(new TypeResource($type));
        }
    }

    /**
     * Duplicate the specified resource.
     *
     * @param  Account  $chart_of_account
     *
     * @return Response
     */
    public function duplicate(Account $chart_of_account)
    {
        $clone = $chart_of_account->duplicate();

        $message = trans('messages.success.duplicated', ['type' => trans_choice('general.accounts', 1)]);

        flash($message)->success();

        return redirect()->route('double-entry.chart-of-accounts.edit', $clone->id);
    }

    /**
     * Import the specified resource.
     *
     * @param  ImportRequest  $request
     *
     * @return Response
     */
    public function import(ImportRequest $request)
    {
        $response = $this->importExcel(new Import, $request, trans_choice('general.accounts', 2));

        if ($response['success']) {
            $response['redirect'] = route('double-entry.chart-of-accounts.index');

            flash($response['message'])->success();
        } else {
            $response['redirect'] = route('import.create', ['double-entry', 'chart-of-accounts']);

            flash($response['message'])->error()->important();
        }

        return response()->json($response);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  Account  $chart_of_account
     * @param  Request  $request
     *
     * @return Response
     */
    public function update(int $id, Request $request)
    {
        // Retrieve validated and prepared data
        $validated = $request->validated();

        // Dynamically resolve model class based on `resource` field
        $modelClass = match ($validated['resource']) {
            'account' => Account::class,
            'type'    => Type::class,
        };

        dd

        // Find model or fail
        $model = $modelClass::findOrFail($id);

        // Handle update logic
        if ($validated['resource'] === 'account') {
            // Pass only validated fields to the job
            $this->dispatch(new UpdateAccount($model, $validated));
            return $this->successResponse(new AccountResource($model->fresh()));
        } else {
            // Update directly for `type`
            $model->update($request->only('name'));
            return $this->successResponse(new TypeResource($model->fresh()));
        }
    }


    /**
     * Enable the specified resource.
     *
     * @param  Account  $chart_of_account
     *
     * @return Response
     */
    public function enable(Account $chart_of_account)
    {
        $response = $this->ajaxDispatch(new UpdateAccount($chart_of_account, request()->merge(['enabled' => 1])));

        if ($response['success']) {
            $response['message'] = trans('messages.success.enabled', ['type' => trans($chart_of_account->name)]);
        }

        return response()->json($response);
    }

    /**
     * Disable the specified resource.
     *
     * @param  Account  $chart_of_account
     *
     * @return Response
     */
    public function disable(Account $chart_of_account)
    {
        $response = $this->ajaxDispatch(new UpdateAccount($chart_of_account, request()->merge(['enabled' => 0])));

        if ($response['success']) {
            $response['message'] = trans('messages.success.disabled', ['type' => trans($chart_of_account->name)]);
        }

        return response()->json($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  Account  $chart_of_account
     *
     * @return Response
     */
    public function destroy(Account $chart_of_account)
    {
        $response = $this->ajaxDispatch(new DeleteAccount($chart_of_account));

        $response['redirect'] = route('double-entry.chart-of-accounts.index');

        if ($response['success']) {
            $message = trans('messages.success.deleted', ['type' => $chart_of_account->name]);

            flash($message)->success();
        }

        if ($response['error']) {
            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    /**
     * Export the specified resource.
     *
     * @return Response
     */
    public function export()
    {
        return $this->exportExcel(new Export, trans_choice('general.accounts', 2));
    }
}
