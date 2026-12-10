<?php

namespace App\Http\Controllers\Common;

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
use App\Utilities\Reports as Utility;
use Illuminate\Http\Request as FormRequest;
use App\Http\Requests\Common\Report as Request;
use Modules\Pos\Models\CashRegister;

class Reports extends Controller
{
    use SearchString;
    /**
     * Instantiate a new controller instance.
     */
    public function __construct()
    {
        // Add CRUD permission check
        $this->middleware('permission:create-common-reports')->only('create', 'store', 'duplicate', 'import');
        $this->middleware('permission:read-common-reports')->only('index', 'show', 'export', "download_pdf");
        $this->middleware('permission:update-common-reports')->only('edit', 'update', 'enable', 'disable');
        $this->middleware('permission:delete-common-reports')->only('destroy');
    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $totals = $icons = $categories = [];

        $reports = Report::orderBy('name')->get();

        foreach ($reports as $report) {
            if (Utility::cannotShow($report->class)) {
                continue;
            }



            $class = Utility::getClassInstance($report, false);


            if (empty($class)) {
                continue;
            }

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

        return $this->response('common.reports.index', compact('categories', 'icons'));
    }

    /**
     * Show the form for viewing the specified resource.
     *
     * @param  Report $report
     * @return Response
     */
    public function show(Report $report)
    {

        if (Utility::cannotShow($report->class)) {
            abort(403);
        }

        $class = Utility::getClassInstance($report);

        return $class->show();
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $classes = Utility::getClasses();

        return view('common.reports.create', compact('classes'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  $request
     * @return Response
     */
    public function store(Request $request)
    {
        $response = $this->ajaxDispatch(new CreateReport($request));

        if ($response['success']) {
            $response['redirect'] = route('reports.index');

            $message = trans('messages.success.added', ['type' => trans_choice('general.reports', 1)]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('reports.create');

            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    /**
     * Duplicate the specified resource.
     *
     * @param  Report  $report
     *
     * @return Response
     */
    public function duplicate(Report $report)
    {
        $clone = $report->duplicate();

        $message = trans('messages.success.duplicated', ['type' => trans_choice('general.reports', 1)]);

        flash($message)->success();

        return redirect()->route('reports.edit', $clone->id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  Report  $report
     *
     * @return Response
     */
    public function edit(Report $report)
    {
        $classes = Utility::getClasses();

        $class = Utility::getClassInstance($report, false);


        return view('common.reports.edit', compact('report', 'classes', 'class'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  Report $report
     * @param  $request
     * @return Response
     */
    public function update(Report $report, Request $request)
    {
        $response = $this->ajaxDispatch(new UpdateReport($report, $request));

        if ($response['success']) {
            $response['redirect'] = route('reports.index');

            $message = trans('messages.success.updated', ['type' => $report->name]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('reports.edit', $report->id);

            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  Report $report
     *
     * @return Response
     */
    public function destroy(Report $report)
    {
        $response = $this->ajaxDispatch(new DeleteReport($report));

        $response['redirect'] = route('reports.index');

        if ($response['success']) {
            $message = trans('messages.success.deleted', ['type' => $report->name]);

            flash($message)->success();
        } else {
            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    /**
     * Print the report.
     *
     * @param  Report $report
     * @return Response
     */
    public function print(Report $report)
    {
        if (Utility::cannotShow($report->class)) {
            abort(403);
        }

        return Utility::getClassInstance($report)->print();
    }

    /**
     * Export the report.
     *
     * @param  Report $report
     * @return Response
     */
    public function export(Report $report)
    {
        if (Utility::cannotShow($report->class)) {
            abort(403);
        }

        return Utility::getClassInstance($report)->export();
    }

    /**
     * Get fields of the specified resource.
     *
     * @return Response
     */
    public function fields()
    {
        $class = request('class');

        if (!class_exists($class)) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => 'Class does not exist',
                'html' => '',
            ]);
        }

        $fields = (new $class())->getFields();

        $html = view('components.reports.fields', compact('fields'))->render();

        return response()->json([
            'success' => true,
            'error' => false,
            'message' => '',
            'html' => $html,
        ]);
    }


    public function download_zip(FormRequest $request)
    {
        $report_at = $this->getSearchStringValue("report_at");
        $company = company();
        $type = $request->type;

        $documents = $this->getSummaryZipReport($type);

        $currency_style = true;
        $main_html = view("reports.tax_summary_zip.main", compact("company", "documents", "report_at", "type"));
        $main_html = $main_html->render();
        $main_html = preg_replace_callback('/>([^<]+)</u', function ($m) {
            $text = str_replace('元', '<span class="sar_symbol">元</span>', $m[1]);
            return '>' . $text . '<';
        }, $main_html);

        $zip_name = Str::of($type . "-" . Date::now())->slug('-');

        $pdf = app('dompdf.wrapper');
        $obj = new Arabic();
        $p = $obj->arIdentify($main_html);

        for ($i = count($p) - 1; $i >= 0; $i -= 2) {
            $arStr   = substr($main_html, $p[$i - 1], $p[$i] - $p[$i - 1]);
            $replace =  $obj->utf8Glyphs($arStr);
            if (!preg_match('#[0-9]#', $replace)) {
                $main_html    = substr_replace($main_html, $replace, $p[$i - 1], $p[$i] - $p[$i - 1]);
            }
        }
        $pdf->loadHTML($main_html);
        $file_name = "index.pdf";

        $zip =  Zip::create($zip_name . ".zip");
        $zip->add($pdf->download($file_name), $file_name);

        if (!empty($documents)) {
            $docs = $documents;
            foreach ($docs as $key => $doc) {
                foreach ($doc["documents"] as $dmkey => $document) {
                    $invoice =  Document::find($document["id"]);
                    $view = view($invoice->template_path, compact('invoice', 'currency_style'));
                    $view = $view->render();
                    $view = preg_replace_callback('/>([^<]+)</u', function ($m) {
                        $text = str_replace('元', '<span class="sar_symbol">元</span>', $m[1]);
                        return '>' . $text . '<';
                    }, $view);

                    $html = mb_convert_encoding($view, 'UTF-8', mb_detect_encoding($view, 'UTF-8, ISO-8859-1', true));
                    $doc_pdf = app('dompdf.wrapper');
                    $doc_pdf->loadHTML($html);

                    $doc_file_name = $doc["contact_name"] . " - " . $doc["contact_tax_number"] . "/" . $document["document_number"];
                    $zip->add($doc_pdf->download($file_name), $doc_file_name . ".pdf");
                }
            }
        }

        return $zip;
    }


    public function getSummaryZipReport($type = '')
    {
        $report_at = $this->getSearchStringValue("report_at");
        $customer = $this->getSearchStringValue("customer");
        $vendor = $this->getSearchStringValue("vendor");

        $documents = Document::paid()->has("item_taxes")
            ->when((!empty($type)), function ($q) use ($type) {
                return $q->where("type", $type);
            })
            ->with("item_taxes")
            ->when(!empty($report_at) && is_array($report_at), function ($query) use ($report_at) {
                return $query->whereBetween("documents.created_at", $report_at);
            })
            ->when(!empty($report_at) && !is_array($report_at), function ($query) use ($report_at) {
                return $query->whereDate("documents.created_at", $report_at);
            })
            ->when(!empty($customer), function ($query) use ($customer) {
                return $query->where("contact_id", $customer);
            })
            ->when(!empty($vendor), function ($query) use ($vendor) {
                return $query->where("contact_id", $vendor);
            })
            ->get();

        $data = [];

        if (!empty($documents)) {


            $i = 0;
            foreach ($documents as $key => $document) {
                $data[$document->contact_id]["contact_id"] = $document->contact_id;
                $data[$document->contact_id]["contact_name"] = $document->contact_name;
                $data[$document->contact_id]["contact_tax_number"] = $document->contact_tax_number;
                $data[$document->contact_id]["documents"][$i] = [
                    "id" => $document->id,
                    "contact_id" => $document->contact_id,
                    "document_number" => $document->document_number,
                    "amount" => $document->amount,
                    "amount_without_tax" => $document->amount_without_tax,
                    "currency_code" => $document->currency_code,
                    "created_at" => $document->created_at,
                ];
                $data[$document->contact_id]["documents"][$i]["taxes"] = $document->item_taxes->toArray();

                $i++;
            }
        }

        return $data;
    }

    public function cashRegisterTransactions($cashRegisterId)
    {
        $cashRegister = CashRegister::with('cashRegisterTransaction')->where('id', $cashRegisterId)->first();

        if(is_null($cashRegister)){
            abort(403);
        }

        $cashRegisterTransactions = optional($cashRegister)->cashRegisterTransaction;

        return view('pos::cash-register.index', compact('cashRegisterTransactions'));
    }
}
