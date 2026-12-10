<?php

namespace App\Http\Controllers\Api\Hub\V2;

use ArPHP\I18N\Arabic;
use App\Traits\Documents;
use App\Models\Document\Document;
use App\Abstracts\Http\Controller;
use App\Jobs\Document\CreateDocument;
use App\Jobs\Document\DeleteDocument;
use App\Jobs\Document\UpdateDocument;
use App\Jobs\Document\DuplicateDocument;
use App\Exports\Purchases\Bills as Export;
use App\Imports\Purchases\Bills as Import;
use App\Http\Requests\Document\Document as Request;
use App\Http\Requests\Common\Import as ImportRequest;
use App\Models\Common\Company;
use Illuminate\Support\Facades\Bus;
use Modules\Inventory\Jobs\TransferOrders\TransferOrderTransferred;
use Modules\Inventory\Models\TransferOrder;
use Illuminate\Http\JsonResponse;
use App\Traits\ApiResponse;
use Maatwebsite\Excel\Facades\Excel;

class BillsController extends Controller
{
    use Documents, ApiResponse;

    public function __construct()
    {
        $this->middleware('subscription')->only('create', 'import');
    }

    public $type = Document::BILL_TYPE;

    public function index(): JsonResponse
    {
        $bills = Document::bill()
            ->with(['contact', 'transactions'])
            ->orderBy('issued_at', 'desc')
            ->paginate(10);

        return $this->successResponses(
            $bills,
            'Bills retrieved successfully',
            200
        );

    }

    public function show(Document $bill): JsonResponse
    {
        return $this->successResponses(
            $bill,
            'Bills retrieved successfully',
            200
        );
    }

    public function store(Request $request): JsonResponse
    {
        if (!$request->items) {
            return $this->errorResponses('No items provided', 400);
        }

        $response = $this->ajaxDispatch(new CreateDocument($request));

        if (!$response['success']) {
            return $this->errorResponses($response['message'], 400);
        }

        return $this->successResponses(
                $response['data'],
                'Bill created successfully',
                200
            );
    }


    public function update($bill, Request $request): JsonResponse
    {
        $bill = Document::findOrFail($bill);

        logger()->info('Updating bill', ['bill_id' => $bill->id]);

        $data = $request->all();
        $data['type'] = $bill->type;
        $data['document'] = $bill->id;

        $request->replace($data); 

        $response = $this->ajaxDispatch(new UpdateDocument($bill, $request));

        if (!$response['success']) {
            return $this->errorResponses($response['message'], 400);
        }

        return $this->successResponses(
                $response['data'],
                trans('messages.success.updated', ['type' => trans_choice('general.bills', 1)]),
                200
            );
    }


    public function destroy(Document $bill): JsonResponse
    {
        $response = $this->ajaxDispatch(new DeleteDocument($bill));

        if (!$response['success']) {
            return $this->errorResponses($response['message'], 400);
        }

        return $this->successResponses([],
                'Bill deleted successfully',
                200
            );
    }


    public function duplicate(Document $bill): JsonResponse
    {
        $clone = $this->dispatch(new DuplicateDocument($bill));

        return $this->successResponses(
                $clone,
                'Bill duplicated successfully',
                201
            );
    }


    public function import(ImportRequest $request): JsonResponse
    {
        $response = $this->importExcel(new Import, $request, trans_choice('general.bills', 2));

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
        $fileName = 'bills_' . now()->timestamp . '.xlsx';
        $path = 'exports/' . $fileName;

        Excel::store(new Export, $path, 'public');

        return $this->successResponses(
            [
                'data' => [
                    'download_url' => asset('storage/' . $path),
                ],
            ],
            'Bills exported successfully',
            201
        );
    }

    public function markReceived(Document $bill): JsonResponse
    {
        event(new \App\Events\Document\DocumentReceived($bill));

        return $this->successResponses(
                $bill,
                'Bill marked as received',
                201
            );
    }


    public function markCancelled(Document $bill): JsonResponse
    {
        event(new \App\Events\Document\DocumentCancelled($bill));

        return $this->successResponses(
                $bill,
                'Bill cancelled successfully',
                201
            );
    }

    public function printBill(Document $bill): JsonResponse
    {
        $bill = $this->prepareBill($bill);

        $html = view($bill->template_path, compact('bill'))->render();

        return $this->successResponses(
            [
                'data' => [
                    'html' => $html,
                ],
            ],
            'success',
            201
        );
    }


    public function pdfBill(Document $bill): JsonResponse
    {
        $bill = $this->prepareBill($bill);

        $currency_style = true;

        $html = view($bill->template_path, compact('bill', 'currency_style'))->render();

        $html = preg_replace_callback('/>([^<]+)</u', function ($m) {
            $text = str_replace('元', '<span class="sar_symbol">元</span>', $m[1]);
            return '>' . $text . '<';
        }, $html);

        $arabic = new Arabic();
        $p = $arabic->arIdentify($html);

        for ($i = count($p) - 1; $i >= 0; $i -= 2) {
            $arStr = substr($html, $p[$i - 1], $p[$i] - $p[$i - 1]);
            $replace = $arabic->utf8Glyphs($arStr);

            $html = substr_replace(
                $html,
                $replace,
                $p[$i - 1],
                $p[$i] - $p[$i - 1]
            );
        }

        // Generate PDF
        $pdf = app('dompdf.wrapper');
        $pdf->loadHTML($html);

        $fileName = $this->getDocumentFileName($bill);

        return $this->successResponses(
            [
                'file_name' => $fileName,
                'pdf_base64' => base64_encode($pdf->output()),
            ],
            'PDF generated successfully',
            200
        );
    }

    protected function prepareBill(Document $bill)
    {
        $paid = 0;

        foreach ($bill->transactions as $item) {
            $amount = $item->amount;

            if ($bill->currency_code != $item->currency_code) {
                $item->default_currency_code = $bill->currency_code;

                $amount = $item->getAmountConvertedFromDefault();
            }

            $paid += $amount;
        }

        $bill->paid = $paid;

        $bill->template_path = 'purchases.bills.print';

        return $bill;
    }


    public function markSaleOrderReceived($saleOrderNumber): JsonResponse
    {
        try {
            $saleOrderRelatedPoId = Document::withoutGlobalScope('App\Scopes\Company')
                ->where('type', 'sales-order')
                ->where('document_number', $saleOrderNumber)
                ->first()?->related_purchase_order_id;

            $transferOrder = TransferOrder::withoutGlobalScope('App\Scopes\Company')
                ->where('transfer_order_number', $saleOrderNumber)
                ->first();

            if ($transferOrder) {
                $company = Company::withoutGlobalScope('App\Scopes\Company')
                    ->find($transferOrder->company_id);

                $company->makeCurrent();
                Bus::dispatchNow(new TransferOrderTransferred($transferOrder->id));
                Company::forgetCurrent();

                return $this->successResponses([],
                    'Transfer order processed successfully',
                    200
                );
            }

            if ($saleOrderRelatedPoId) {
                $bill = Document::withoutGlobalScope('App\Scopes\Company')
                    ->where('type', 'bill')
                    ->where('related_purchase_order_id', $saleOrderRelatedPoId)
                    ->first();

                $company = Company::withoutGlobalScope('App\Scopes\Company')
                    ->find($bill->company_id);

                $company->makeCurrent();
                event(new \App\Events\Document\DocumentReceived($bill));
                Company::forgetCurrent();

                return $this->successResponses([],
                    'Bill marked as received',
                    200
                );
            }

             return $this->errorResponses('Not found', 404);

        } catch (\Throwable $e) {
            return $this->errorResponses(
                'Something went wrong while mark sale order received',
                500,
                [
                    'error' => $e->getMessage()
                ]
            );
        }
    }




}