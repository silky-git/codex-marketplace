<?php

namespace App\Http\Controllers\Api\Hub\V2;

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
use Illuminate\Support\Str;
use Illuminate\Http\JsonResponse;
use Maatwebsite\Excel\Facades\Excel;


class VendorsController extends Controller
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


    public function index(): JsonResponse
    {
        $search = request('search');
        $name = request('name');
        $isFilterCommand = false;

        $query = Contact::vendor()->with('bills.transactions');

        if ($search && !empty(trim($search))) {
            $cleanSearch = trim($search, ' "\'');
            $isFilterCommand = Str::contains($cleanSearch, ':');
        }

        if (!empty($name)) {

            $lowerName = strtolower($name);
            $likeTerm = '%' . $lowerName . '%';

            $query->where(function ($q) use ($likeTerm) {
                $q->where(function ($jsonGroupQ) use ($likeTerm) {
                    $jsonGroupQ->whereRaw('JSON_VALID(name) = 1')
                        ->where(function ($jsonSearchQ) use ($likeTerm) {
                            $jsonSearchQ
                                ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"ar-SA\""))) LIKE ?', [$likeTerm])
                                ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"ar\""))) LIKE ?', [$likeTerm])
                                ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"en-GB\""))) LIKE ?', [$likeTerm])
                                ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"en\""))) LIKE ?', [$likeTerm]);
                        });

                    $jsonGroupQ->orWhere('name', 'LIKE', $likeTerm);
                })
                ->orWhere("email", "like", $likeTerm)
                ->orWhere("tax_number", "like", $likeTerm)
                ->orWhere("phone", "like", $likeTerm);
            });

            $vendors = $query->enabled()->limit(10)->get();

            return $this->successResponses(
                $vendors,
                'Vendors retrieved successfully',
                200
            );
        }

        // General search
        if ($search && !$isFilterCommand) {

            $lowerCleanSearch = strtolower($cleanSearch);
            $likeTerm = '%' . $lowerCleanSearch . '%';

            $query->where(function ($q) use ($likeTerm) {
                $q->where(function ($jsonGroupQ) use ($likeTerm) {
                    $jsonGroupQ->whereRaw('JSON_VALID(name) = 1')
                        ->where(function ($jsonSearchQ) use ($likeTerm) {
                            $jsonSearchQ
                                ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"ar-SA\""))) LIKE ?', [$likeTerm])
                                ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"ar\""))) LIKE ?', [$likeTerm])
                                ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"en-GB\""))) LIKE ?', [$likeTerm])
                                ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"en\""))) LIKE ?', [$likeTerm]);
                        });

                    $jsonGroupQ->orWhere('name', 'LIKE', $likeTerm);
                })
                ->orWhere("email", "like", $likeTerm)
                ->orWhere("tax_number", "like", $likeTerm)
                ->orWhere("phone", "like", $likeTerm);
            });
        }

        // Pagination / default listing
        $vendors = $query->paginate((int) request()->get('limit', 25));

        return $this->successResponses(
                $vendors,
                'Vendors retrieved successfully',
                200
            );
    }


    public function show(Contact $vendor): JsonResponse
    {
        return $this->successResponses(
            $vendor,
            'Vendor retrieved successfully',
            200
        );
    }


    public function store(Request $request): JsonResponse
    {
        $response = $this->ajaxDispatch(new CreateContact($request));

        if (!$response['success']) {
            return $this->errorResponses($response['message'], 400);
        }

        return $this->successResponses(
                $response['data'],
                'Vendor created successfully',
                201
            );
    }

    public function update(Contact $vendor, Request $request): JsonResponse
    {
        $response = $this->ajaxDispatch(new UpdateContact($vendor, $request));

        if (!$response['success']) {
             return $this->errorResponses($response['message'], 400);
        }

        return $this->successResponses(
                $response['data'],
                'Vendor updated successfully',
                200
            );
    }


    public function destroy(Contact $vendor): JsonResponse
    {
        $response = $this->ajaxDispatch(new DeleteContact($vendor));

        if (!$response['success']) {
            return $this->errorResponses($response['message'], 400);
        }

        return $this->successResponses([],
                'Vendor deleted successfully',
                200
            );
    }


    public function duplicate(Contact $vendor): JsonResponse
    {
        $clone = $this->dispatch(new DuplicateContact($vendor));

        return $this->successResponses(
                $clone,
                'Vendor duplicated successfully',
                201
            );
    }


    public function import(ImportRequest $request): JsonResponse
    {
        $response = $this->importExcel(new Import, $request, trans_choice('general.vendors', 2));

        if (!$response['success']) {
             return $this->errorResponses($response['message'], 400);
        }

        return $this->successResponses([],
                $response['message'],
                200
            );
    }



    public function export(): JsonResponse
    {
        $fileName = 'vendors_' . now()->timestamp . '.xlsx';
        $path = 'exports/' . $fileName;

        Excel::store(new Export, $path, 'public');

        return $this->successResponses(
            [
                'data' => [
                    'download_url' => asset('storage/' . $path),
                ],
            ],
            'Vendors exported successfully',
            201
        );
    }


    public function enable(Contact $vendor): JsonResponse
    {
        $response = $this->ajaxDispatch(
            new UpdateContact($vendor, request()->merge(['enabled' => 1]))
        );

        return $response['success'] ? $this->successResponses(null, 'Vendor enabled successfully') : $this->errorResponses($response['message'], 400);
    }

    public function disable(Contact $vendor): JsonResponse
    {
        $response = $this->ajaxDispatch(
            new UpdateContact($vendor, request()->merge(['enabled' => 0]))
        );

        return $response['success'] ? $this->successResponses(null, 'Vendor disabled successfully') : $this->errorResponses($response['message'], 400); 
    }


    public function createBill(Contact $vendor): JsonResponse
    {
        return $this->successResponses(
            [
                'contact' => $vendor,
            ],
            'Success', 200
         );
    }

    public function createExpense(Contact $vendor): JsonResponse
    {
        return $this->successResponses(
                    [
                        'contact' => $vendor,
                        'type' => 'expense',
                    ],
                    'Success', 200
                );
    }

    public function sendInvitation($id): JsonResponse
    {
        $contact = Contact::findOrFail($id);

        if (!$contact->email) {
            return $this->errorResponses('Vendor does not have an email address', 400);
        }

        $company = company();

        Mail::to($contact->email)->send(
            new SendInvitationMailToMarketPlace([
                'name' => $company->name ?? 'System'
            ])
        );

       return $this->successResponses(
            null,
            'Invitation email sent successfully',
            200
         );
    }


}