<?php

namespace App\Http\Controllers\Purchases;

use App\Abstracts\Http\Controller;
use App\Exports\Purchases\Vendors as Export;
use App\Http\Requests\Common\Contact as Request;
use App\Http\Requests\Common\Import as ImportRequest;
use App\Imports\Purchases\Vendors as Import;
use App\Jobs\Common\CreateContact;
use App\Jobs\Common\DeleteContact;
use App\Jobs\Common\DuplicateContact;
use App\Jobs\Common\UpdateContact;
use App\Mail\SendInvitationMailToMarketPlace;
use App\Models\Common\Contact;
use App\Traits\Contacts;
use Illuminate\Support\Facades\Mail;
use Modules\DoubleEntry\Models\Account as Coa;
use Illuminate\Support\Str;


class Vendors extends Controller
{
    use Contacts;

    public function __construct()
    {
        $this->middleware('subscription')->only('create', 'import');
    }

    /**
     * @var string
     */
    public $type = Contact::VENDOR_TYPE;

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $search = request('search');
        $name = request()->get("name");
        $isFilterCommand = false;

        if (request()->ajax()) {

            $vendors = Contact::vendor()->with('bills.transactions');

            if (!empty($name)) {

                $lowerName = strtolower($name);
                $likeTerm = '%' . $lowerName . '%';

                $vendors->where(function($q) use ($likeTerm) {
                    $q->where(function ($jsonGroupQ) use ($likeTerm) {
                        $jsonGroupQ->whereRaw('JSON_VALID(name) = 1')
                                    ->where(function ($jsonSearchQ) use ($likeTerm) {
                                        $jsonSearchQ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"ar-SA\""))) LIKE ?', [$likeTerm])
                                                    ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"ar\""))) LIKE ?', [$likeTerm]);
                                        $jsonSearchQ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"en-GB\""))) LIKE ?', [$likeTerm])
                                                    ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"en\""))) LIKE ?', [$likeTerm]);
                                    });
                        $jsonGroupQ->orWhere('name', 'LIKE', $likeTerm);
                    });

                    $q->orWhere("email", "like", $likeTerm)
                      ->orWhere("tax_number", "like", $likeTerm)
                      ->orWhere("phone", "like", $likeTerm);
                });
            }

            $vendors = $vendors->enabled()->limit(10)->get();

        } else {

            $query = Contact::vendor()->with('bills.transactions');

            if ($search && !empty(trim($search))) {
                $cleanSearch = trim($search, ' "\'');
                $isFilterCommand = Str::contains($cleanSearch, ':');
            }

            if ($search && !$isFilterCommand) {

                $lowerCleanSearch = strtolower($cleanSearch);
                $likeTerm = '%' . $lowerCleanSearch . '%';

                $query->where(function($q) use ($likeTerm) {
                    $q->where(function ($jsonGroupQ) use ($likeTerm) {
                        $jsonGroupQ->whereRaw('JSON_VALID(name) = 1')
                                    ->where(function ($jsonSearchQ) use ($likeTerm) {
                                        $jsonSearchQ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"ar-SA\""))) LIKE ?', [$likeTerm])
                                                    ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"ar\""))) LIKE ?', [$likeTerm]);
                                        $jsonSearchQ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"en-GB\""))) LIKE ?', [$likeTerm])
                                                    ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"en\""))) LIKE ?', [$likeTerm]);
                                    });
                        $jsonGroupQ->orWhere('name', 'LIKE', $likeTerm);
                    });

                    $q->orWhere("email", "like", $likeTerm)
                      ->orWhere("tax_number", "like", $likeTerm)
                      ->orWhere("phone", "like", $likeTerm);
                });

                $vendors = $query->paginate((int) request()->get('limit', 25));

            } else {
                $vendors = $query->collect();
            }
        }

        return $this->response('purchases.vendors.index', compact('vendors'));
    }

    /**
     * Show the form for viewing the specified resource.
     *
     * @param  Contact  $vendor
     *
     * @return Response
     */
    public function show(Contact $vendor)
    {
        return view('purchases.vendors.show', compact('vendor'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        return view('purchases.vendors.create');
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
        $response = $this->ajaxDispatch(new CreateContact($request));

        if ($response['success']) {
            $response['redirect'] = route('vendors.show', $response['data']->id);

            $message = trans('messages.success.added', ['type' => trans_choice('general.vendors', 1)]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('vendors.create');

            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    /**
     * Duplicate the specified resource.
     *
     * @param  Contact  $vendor
     *
     * @return Response
     */
    public function duplicate(Contact $vendor)
    {
        $clone = $this->dispatch(new DuplicateContact($vendor));

        $message = trans('messages.success.duplicated', ['type' => trans_choice('general.vendors', 1)]);

        flash($message)->success();

        return redirect()->route('vendors.edit', $clone->id);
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
        $response = $this->importExcel(new Import, $request, trans_choice('general.vendors', 2));

        if ($response['success']) {
            $response['redirect'] = route('vendors.index');

            flash($response['message'])->success();
        } else {
            $response['redirect'] = route('import.create', ['purchases', 'vendors']);

            flash($response['message'])->error()->important();
        }

        return response()->json($response);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  Contact  $vendor
     *
     * @return Response
     */
    public function edit(Contact $vendor)
    {
        $vendor->create_chart_of_account = false;
        if (!empty(Coa::name($vendor->name)->first())) {
            $vendor->create_chart_of_account = "true";
        }
        return view('purchases.vendors.edit', compact('vendor'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  Contact $vendor
     * @param  Request $request
     *
     * @return Response
     */
    public function update(Contact $vendor, Request $request)
    {
        $response = $this->ajaxDispatch(new UpdateContact($vendor, $request));

        if ($response['success']) {
            $response['redirect'] = route('vendors.index');

            $message = trans('messages.success.updated', ['type' => $vendor->name]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('vendors.edit', $vendor->id);

            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    /**
     * Enable the specified resource.
     *
     * @param  Contact $vendor
     *
     * @return Response
     */
    public function enable(Contact $vendor)
    {
        $response = $this->ajaxDispatch(new UpdateContact($vendor, request()->merge(['enabled' => 1])));

        if ($response['success']) {
            $response['message'] = trans('messages.success.enabled', ['type' => $vendor->name]);
        }

        return response()->json($response);
    }

    /**
     * Disable the specified resource.
     *
     * @param  Contact $vendor
     *
     * @return Response
     */
    public function disable(Contact $vendor)
    {
        $response = $this->ajaxDispatch(new UpdateContact($vendor, request()->merge(['enabled' => 0])));

        if ($response['success']) {
            $response['message'] = trans('messages.success.disabled', ['type' => $vendor->name]);
        }

        return response()->json($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  Contact $vendor
     *
     * @return Response
     */
    public function destroy(Contact $vendor)
    {
        $response = $this->ajaxDispatch(new DeleteContact($vendor));

        $response['redirect'] = route('vendors.index');

        if ($response['success']) {
            $message = trans('messages.success.deleted', ['type' => $vendor->name]);

            flash($message)->success();
        } else {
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
        return $this->exportExcel(new Export, trans_choice('general.vendors', 2));
    }

    public function createBill(Contact $vendor)
    {
        $data['contact'] = $vendor;

        return redirect()->route('bills.create')->withInput($data);
    }

    public function createExpense(Contact $vendor)
    {
        $data['contact'] = $vendor;

        return redirect()->route('transactions.create', ['type' => 'expense'])->withInput($data);
    }

    public function sendInvitation($id)
    {
        $contact = Contact::findOrFail($id);
        $company = company();
        $data = ['name' => $company->name] ?? 'Silky Systems';
        if ($contact->email) {
            Mail::to($contact->email)->send(new SendInvitationMailToMarketPlace($data));
        }
        return redirect()->route('vendors.index');
    } //send invitation to marketplace
}
