<?php

namespace App\Http\Controllers\Common\V2;

use Zip;
use ArPHP\I18N\Arabic;
use App\Utilities\Date;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use App\Traits\SearchString;
use App\Models\Common\Report;
use App\Models\Common\Contact;
use App\Jobs\Common\CreateReport;
use App\Jobs\Common\DeleteReport;
use App\Jobs\Common\UpdateReport;
use App\Models\Document\Document;
use App\Abstracts\Http\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Pos\Models\CashRegister;
use App\Reports\V2\SaleSummaryReport;
use App\Utilities\Reports as Utility;
use Illuminate\Http\Request as FormRequest;
use App\Http\Requests\Common\Report as Request;

class Reports extends Controller
{
    use SearchString;
    /**
     * Instantiate a new controller instance.
     */
    public function __construct()
    {
        // Add CRUD permission check
        // $this->middleware('permission:create-common-reports')->only('create', 'store', 'duplicate', 'import');
        // $this->middleware('permission:read-common-reports')->only('index', 'show', 'export', "download_pdf");
        // $this->middleware('permission:update-common-reports')->only('edit', 'update', 'enable', 'disable');
        // $this->middleware('permission:delete-common-reports')->only('destroy');
    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        return $this->response('common.reports.v2.index',);
    }



    public function get_all_reports()
    {

        $reports = Report::custom()->select([
            "name", "id",
            "class", "description",
        ])->orderBy('name')->get();

        $categories = [];
        foreach ($reports as $report) {
            // dump($report->id . "-------" . $report->class);

            $class = Utility::getClassInstance($report, false);


            if (in_array($report->class, ['Modules\SalesPurchaseOrders\Reports\v2\VendorSummary','App\Reports\V2\SaleSummaryReport', 'App\Reports\V2\SaleSummaryReport','Modules\Pos\Reports\V2\EmployeeShiftReport'])) {
                $class = new $report->class($report);
            }
            if (empty($class)) {
                continue;
            }

            $report->icon = $class->getIcon();
            $icons[$report->id] = $class->getIcon();
            if (empty($categories[$class->getCategory()])) {
                $categories[$class->getCategory()] = [
                    'name' => $class->getCategory(),
                    'description' => $class->getCategoryDescription(),
                    'reports' => [$report],
                ];
            } else {
                $categories[$class->getCategory()]['reports'][] = $report;
            }
        }


        //convert to array
        $categories = array_values($categories);

        return response()->json([
            "status" => true,
            "data" => $categories,
        ]);
    }



    public function show($id)
    {
        $report = Report::findOrFail($id);

        if (!Utility::checkClassExists($report->class)) {
            return response()->json([
                "status" => false,
                "data" => [],
                "message" => "Report not found",
            ]);
        }

        $class = Utility::fetchInstance($report);

        $class = new $report->class($report);

        // check if getData method exists in $class and call it
        if (method_exists($class, 'getData')) {
            $data = $class->getData();
        } else {
            $data = [];
        }

        return response()->json([
            "status" => true,
            "data" => $data,
            "message" => "Report fetched successfully",
        ]);
    }
}
