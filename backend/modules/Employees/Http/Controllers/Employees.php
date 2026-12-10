<?php

namespace Modules\Employees\Http\Controllers;

use ArPHP\I18N\Arabic;
use App\Traits\Modules;
use App\Models\Setting\Currency;
use Illuminate\Http\JsonResponse;
use App\Abstracts\Http\Controller;
use App\Jobs\Common\UpdateContact;
use Illuminate\Http\RedirectResponse;
use Modules\Employees\Models\Employee;
use Modules\Employees\Models\Department;
use Modules\Employees\Exports\Employees as Export;
use Modules\Employees\Imports\Employees as Import;
use Modules\Employees\Jobs\Employee\CreateEmployee;
use Modules\Employees\Jobs\Employee\DeleteEmployee;
use Modules\Employees\Jobs\Employee\UpdateEmployee;
use App\Http\Requests\Common\Import as ImportRequest;
use Modules\Employees\Http\Requests\Employee as Request;
use Modules\Employees\Jobs\Employee\CreateEmployeeContact;
use Modules\Employees\Jobs\Employee\UpdateEmployeeContact;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Str;


class Employees extends Controller
{
    use Modules;

    public function __construct()
    {
        // Add CRUD permission check
        $this->middleware('permission:create-employees-employees')->only(['create', 'store', 'duplicate', 'import']);
        $this->middleware('permission:read-employees-employees')->only(['index', 'show', 'edit', 'export']);
        $this->middleware('permission:update-employees-employees')->only(['update', 'enable', 'disable']);
        $this->middleware('permission:delete-employees-employees')->only('destroy');
    }


    public function index()
    {
        $search = request('search') ?? request('name'); 
        $isDropdown = request()->has('dropdown');
        $isFilterCommand = false;
        
        if (request()->ajax() || $isDropdown) {
            
            $query = Employee::with('contact', 'department')->enabled();
            
            if ($search && !empty(trim($search))) {
                
                $cleanSearch = trim($search, ' "\'');
                $likeTerm = '%' . strtolower($cleanSearch) . '%'; 

                $query->whereHas('contact', function ($q) use ($likeTerm) {
                    
                    $q->where(function($qq) use ($likeTerm) {
                        
                        $qq->where("email", "like", $likeTerm)
                           ->orWhere("phone", "like", $likeTerm);

                        $qq->orWhere(function ($jsonGroupQ) use ($likeTerm) {
                            $jsonGroupQ->whereRaw('JSON_VALID(name) = 1')
                                        ->where(function ($jsonSearchQ) use ($likeTerm) {
                                            $jsonSearchQ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"ar-SA\""))) LIKE ?', [$likeTerm])
                                                        ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"ar\""))) LIKE ?', [$likeTerm]);
                                            $jsonSearchQ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"en-GB\""))) LIKE ?', [$likeTerm])
                                                        ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"en\""))) LIKE ?', [$likeTerm]);
                                        });
                            $jsonGroupQ->orWhere('name', 'LIKE', $likeTerm);
                        });
                    });
                });
            }
            
            if (!$isDropdown && !request('search')) { 
                $query->limit(10);
            }

            $employees = $query->get(); 

            return response()->json([
                'data' => $employees,
            ]);
        }

        $query = Employee::with('contact', 'department');
        
        if ($search && !empty(trim($search))) {
            $cleanSearch = trim($search, ' "\'');
            $isFilterCommand = Str::contains($cleanSearch, ':'); 
        }

        if ($search && !$isFilterCommand) {

            $lowerCleanSearch = strtolower($cleanSearch);
            $likeTerm = '%' . $lowerCleanSearch . '%';

            $query->where(function ($q) use ($likeTerm) {

                $q->whereHas('department', function ($deptQuery) use ($likeTerm) {
                    $deptQuery->where('name', 'LIKE', $likeTerm);
                });

                $q->orWhereHas('contact', function ($contactQuery) use ($likeTerm) {
                    $contactQuery->where(function ($qq) use ($likeTerm) {

                        $qq->where('email', 'LIKE', $likeTerm)
                           ->orWhere('phone', 'LIKE', $likeTerm);

                        $qq->orWhere(function ($jsonGroupQ) use ($likeTerm) {
                            $jsonGroupQ->whereRaw('JSON_VALID(name) = 1')
                                        ->where(function ($jsonSearchQ) use ($likeTerm) {
                                            $jsonSearchQ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"ar-SA\""))) LIKE ?', [$likeTerm])
                                                        ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"ar\""))) LIKE ?', [$likeTerm]);
                                            $jsonSearchQ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"en-GB\""))) LIKE ?', [$likeTerm])
                                                        ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"en\""))) LIKE ?', [$likeTerm]);
                                        });
                            $jsonGroupQ->orWhere('name', 'LIKE', $likeTerm);
                        });
                    });
                });
            });

            $employees = $query->orderBy('id', 'desc')->paginate((int) request()->get('limit', 25));
            
        } else {
            $employees = $query->collect('contact.name');
        }

        return view('employees::employees.index', compact('employees'));
    }
    public function show(Employee $employee)
    {
        $payroll = $this->moduleIsEnabled('payroll');
        $assets = $this->moduleIsEnabled('assets');
        $leaves = $this->moduleIsEnabled('leaves');

        return view('employees::employees.show', compact('employee', 'payroll', 'assets', 'leaves'));
    }

    public function create()
    {
        $departments = Department::enabled()->orderBy('name')->take(setting('default.select_limit'))->get();

        $genders = Employee::getAvailableGenders();

        $currencies = Currency::enabled()->pluck('name', 'code');

        $currency = Currency::where('code', '=', setting('default.currency'))->first();

        $file_types = $this->getFileTypes();

        return view('employees::employees.create', compact('departments', 'genders', 'currencies', 'currency', 'file_types'));
    }

    public function store(Request $request): JsonResponse
    {

        $response = $this->ajaxDispatch(new CreateEmployeeContact($request));

        if ($response['success']) {
            $contact = $response['data'];

            $request['contact_id'] = $contact->id;

            $this->dispatch(new CreateEmployee($request));

            $response['redirect'] = route('employees.employees.index');

            $message = trans('messages.success.added', ['type' => trans_choice('employees::general.employees', 1)]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('employees.employees.create');
        }
        return response()->json($response);
    }

    public function edit(Employee $employee)
    {
        if (empty($employee->contact)) {
            return redirect()->back();
        }

        $departments = Department::enabled()->orderBy('name')->take(setting('default.select_limit'))->get();

        $genders = Employee::getAvailableGenders();

        $currencies = Currency::enabled()->pluck('name', 'code');

        $currency = Currency::where('code', '=', $employee->contact->currency_code)->first();

        $file_types = $this->getFileTypes();

        return view('employees::employees.edit', compact('employee', 'departments', 'genders', 'currencies', 'currency', 'file_types'));
    }

    public function update(Employee $employee, Request $request)
    {
        if (!$request->has('termination_date')) {
            $request->merge(['termination_date' => null]);
        }

        $response = $this->ajaxDispatch(new UpdateEmployee($employee, $request));

        if ($response['success']) {
            $response['redirect'] = route('employees.employees.index');

            $message = trans('messages.success.updated', ['type' => $employee->contact->name]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('employees.employees.edit', $employee->id);

            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    public function destroy(Employee $employee)
    {
        $response = $this->ajaxDispatch(new DeleteEmployee($employee));

        $response['redirect'] = route('employees.employees.index');

        if ($response['success']) {
            $message = trans('messages.success.deleted', ['type' => $employee->contact->name]);

            flash($message)->success();
        } else {
            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    public function disable(Employee $employee): JsonResponse
    {
        $response = $this->ajaxDispatch(new UpdateEmployeeContact($employee->contact, request()->merge(['enabled' => 0])));

        if ($response['success']) {
            $response['message'] = trans('messages.success.disabled', ['type' => $employee->contact->name]);
        }

        return response()->json($response);
    }

    public function enable(Employee $employee): JsonResponse
    {
        $response = $this->ajaxDispatch(new UpdateContact($employee->contact, request()->merge(['enabled' => 1])));

        if ($response['success']) {
            $response['message'] = trans('messages.success.enabled', ['type' => $employee->contact->name]);
        }

        return response()->json($response);
    }

    public function duplicate(Employee $employee): RedirectResponse
    {
        $clone = $employee->duplicate();

        $message = trans('messages.success.duplicated', ['type' => trans_choice('employees::general.employees', 1)]);

        flash($message)->success();

        return redirect()->route('employees.employees.edit', $clone->id);
    }

    public function export()
    {
        return $this->exportExcel(new Export, trans_choice('employees::general.employees', 2));
    }

    public function import(ImportRequest $request): JsonResponse
    {
        $response = $this->importExcel(new Import, $request, trans_choice('employees::general.employees', 2));

        if ($response['success']) {
            $response['redirect'] = route('employees.employees.index');

            flash($response['message'])->success();
        } else {
            $response['redirect'] = route('import.create', ['employees', 'employees']);

            flash($response['message'])->error()->important();
        }

        return response()->json($response);
    }

    private function getFileTypes()
    {
        $file_types = [];

        $file_type_mimes = explode(',', config('filesystems.mimes'));

        foreach ($file_type_mimes as $mime) {
            $file_types[] = '.' . $mime;
        }

        return implode(',', $file_types);
    }

    public function printPdfProfile(Employee $employee)
    {
        $pdf = app('dompdf.wrapper');
        $qrCodes = [
            'https://i.ibb.co/6D4Q0x9/frame.png',
            'https://i.ibb.co/6D4Q0x9/frame.png',
            'https://i.ibb.co/6D4Q0x9/frame.png',
        ];

        $employee->company_logo = company()->image_url;

        $html = view('employees::employees.profile', compact('employee', 'qrCodes'))->render();
        //$html = mb_convert_encoding($view, 'HTML-ENTITIES', 'UTF-8');
        $obj = new Arabic();
        $p = $obj->arIdentify($html);

        for ($i = count($p) - 1; $i >= 0; $i -= 2) {
            $arStr   = substr($html, $p[$i - 1], $p[$i] - $p[$i - 1]);
            $replace =  $obj->utf8Glyphs($arStr);
            $html    = substr_replace($html, $replace, $p[$i - 1], $p[$i] - $p[$i - 1]);
        }
        $pdf = app('dompdf.wrapper');
        $pdf->loadHTML($html);

        return $pdf->download($employee->contact->name . '-profile' . '.pdf');
    }
}
