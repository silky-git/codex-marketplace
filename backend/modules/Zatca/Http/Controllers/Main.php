<?php

namespace Modules\Zatca\Http\Controllers;

use App\Abstracts\Http\Controller;
use App\Models\Document\Document;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Zatca\Classes\DocumentType;
use Modules\Zatca\Classes\InvoiceType;
use Modules\Zatca\Classes\PaymentType;
use Modules\Zatca\FatooraZatca\Zatca;
use Modules\Zatca\Helpers\ConfigHelper;
use Modules\Zatca\Jobs\CreateZatcaReportedInvoice;
use Modules\Zatca\Jobs\ZatcaCreateSettingKeys;
use Modules\Zatca\Models\ZatcaSetting;
use Modules\Zatca\Models\ZatcaSettingKey;
use Modules\Zatca\Objects\Client;
use Modules\Zatca\Objects\Invoice;
use Modules\Zatca\Objects\InvoiceItem;
use Modules\Zatca\Objects\Seller;
use Modules\Zatca\Objects\Setting;
use Modules\Zatca\Services\ReportInvoiceService;
use Modules\Zatca\Services\SettingService;

class Main extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
              return redirect()->route('zatca.invoices.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        return view('zatca::create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        return view('zatca::show');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        return view('zatca::edit');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        //
    }
}
