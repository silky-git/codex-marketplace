<?php

namespace Modules\SalesPurchaseOrders\Http\Controllers\Api\Hub\V2;

use App\Abstracts\Http\Controller;
use App\Events\Document\DocumentCancelled;
use App\Events\Document\DocumentPrinting;
use App\Events\Document\DocumentSent;
use App\Http\Requests\Common\Import as ImportRequest;
use App\Http\Requests\Document\Document as Request;
use App\Jobs\Document\CreateDocument;
use App\Jobs\Document\DeleteDocument;
use App\Jobs\Document\DuplicateDocument;
use App\Jobs\Document\UpdateDocument;
use App\Models\Setting\Currency;
use App\Traits\Currencies;
use App\Traits\DateTime;
use App\Traits\Documents;
use App\Utilities\Date;
use Illuminate\Http\JsonResponse;
use App\Traits\ApiResponse;
use Illuminate\Support\Str;
use Modules\SalesPurchaseOrders\Events\Issued;
use Modules\SalesPurchaseOrders\Imports\SalesPurchaseOrder as Import;
use Modules\SalesPurchaseOrders\Exports\SalesPurchaseOrders as Export;
use Modules\SalesPurchaseOrders\Models\PurchaseOrder\Model as Document;
use Modules\SalesPurchaseOrders\Notifications\PurchaseOrder as Notification;

class PurchaseOrdersController extends Controller
{
    use Currencies, DateTime, Documents, ApiResponse;

    /**
     * @var string
     */
    public $type = Document::TYPE;


    public function index(): JsonResponse
    {
        $query = Document::purchase()
            ->with(['contact', 'transactions']);

        $search = request('search');
        $isFilterCommand = false;

        if ($search && !empty(trim($search))) {
            $cleanSearch = trim($search, ' "\'');

            $isFilterCommand = Str::contains($cleanSearch, ':');
        }

        if ($search && !$isFilterCommand) {

            $lowerCleanSearch = strtolower($cleanSearch);
            $likeTerm = '%' . $lowerCleanSearch . '%';

            $query->where(function ($q) use ($likeTerm) {
                $q->where('contact_name', 'LIKE', $likeTerm)
                ->orWhere('document_number', 'LIKE', $likeTerm)
                ->orWhere('contact_email', 'LIKE', $likeTerm);
            });
        }

        $purchaseOrders = $query
            ->orderBy('document_number', 'desc')
            ->paginate(10); // better for API
        
        return $this->successResponses(
            $purchaseOrders,
            'Purchase orders retrieved successfully',
            200
        );
    }



    public function show(Document $purchaseOrder): JsonResponse
    {
        $currency = Currency::where('code', $purchaseOrder->currency_code)->first();

        // Map totals dynamically
        foreach ($purchaseOrder->totals_sorted as $document_total) {
            $purchaseOrder->{$document_total->code} = $document_total->amount;
        }

        // Format total
        $formattedTotal = money($purchaseOrder->total, $currency->code, true)->format();

        // Convert back to numeric
        $purchaseOrder->grand_total = money($formattedTotal, $currency->code)->getAmount();

        // Adjust if paid exists
        if (!empty($purchaseOrder->paid)) {
            $purchaseOrder->grand_total = round(
                $purchaseOrder->total - $purchaseOrder->paid,
                $currency->precision
            );
        }

    
        return $this->successResponses(
            $purchaseOrder,
            'Purchase order retrieved successfully',
            200
        );
    }


    public function store(Request $request): JsonResponse
    {
        $response = $this->ajaxDispatch(new CreateDocument($request));

        if (!$response['success']) {
            return $this->errorResponses(
                    $response['message'] ?? 'Failed to create purchase order',
                    400
                );
        }

        $document = $response['data'];

        $emailSent = false;

        // Handle email sending
        if ($request->boolean('senddocument')) {
            $purchaseOrderModelClass = \Modules\SalesPurchaseOrders\Models\PurchaseOrder\Model::class;

            $purchaseOrder = $purchaseOrderModelClass::find($document->id);

            if ($purchaseOrder) {
                $this->emailPurchaseOrder($purchaseOrder);
                $emailSent = true;
            }
        }

        return $this->successResponses(
            [
                'document' => $document,
                'meta' => [
                    'email_sent' => $emailSent,
                ],
            ],
            $emailSent
                ? 'Purchase order created and email sent successfully'
                : 'Purchase order created successfully',
            201
        );

    }



    public function duplicate(Document $purchaseOrder): JsonResponse
    {
        try {
            $clone = $this->dispatch(new DuplicateDocument($purchaseOrder));

            return $this->successResponses(
                $clone,
                'Purchase order duplicated successfully',
                201
            );

        } catch (\Throwable $e) {
            return $this->errorResponses(
                'Failed to duplicate purchase order',
                500,
                [
                    'error' => $e->getMessage()
                ]
            );
        }
    }


    public function import(ImportRequest $request): JsonResponse
    {
        try {
            $response = $this->importExcel(
                new Import(Document::TYPE),
                $request,
                trans_choice('sales-purchase-orders::general.purchase_orders', 2)
            );

            if (!$response['success']) {
                return $this->errorResponses(
                    $response['message'] ?? 'Import failed',
                    400
                );
            }

            return $this->successResponses(
                [
                    'imported' => true,
                ],
                $response['message'] ?? 'Import completed successfully',
                200
            );

        } catch (\Throwable $e) {
            return $this->errorResponses(
                'Something went wrong during import',
                500,
                [
                    'error' => $e->getMessage()
                ]
            );
        }
    }

    public function export()
    {
        return \Maatwebsite\Excel\Facades\Excel::download(
            new Export(null, Document::TYPE),
            'purchase_orders.xlsx'
        );
    }


    public function update(Document $purchaseOrder, Request $request): JsonResponse
    {
        try {
            $response = $this->ajaxDispatch(
                new UpdateDocument($purchaseOrder, $request)
            );

            if (!$response['success']) {
                return $this->errorResponses(
                    $response['message'] ?? 'Failed to update purchase order',
                    400
                );
            }

            $document = $response['data'];

            return $this->successResponses(
                $document,
                'Purchase order updated successfully',
                200
            );

        } catch (\Throwable $e) {
            return $this->errorResponses(
                'Something went wrong while updating purchase order',
                500,
                [
                    'error' => $e->getMessage() 
                ]
            );
        }
    }


    public function destroy(Document $purchaseOrder): JsonResponse
    {
        try {
            $response = $this->ajaxDispatch(
                new DeleteDocument($purchaseOrder)
            );

            if (!$response['success']) {
                return $this->errorResponses(
                    $response['message'] ?? 'Failed to delete purchase order',
                    400
                );
            }

    
            return $this->successResponses(
                [],
                'Purchase order deleted successfully',
                200
            );



        } catch (\Throwable $e) {
            return $this->errorResponses(
                'Something went wrong while deleting purchase order',
                500,
                [
                    'error' => $e->getMessage()
                ]
            );
        }
    }


    public function markSent(Document $purchaseOrder): JsonResponse
    {
        event(new DocumentSent($purchaseOrder));

        return $this->successResponses(
                $purchaseOrder,
                'Purchase order marked as sent successfully',
                200
        );
    }

    public function markIssued(Document $purchaseOrder): JsonResponse
    {
        event(new Issued($purchaseOrder));

        return $this->successResponses(
                    $purchaseOrder,
                    'Purchase order marked as issued successfully',
                    200
                );
    }


    public function convertToBill(Document $purchaseOrder): JsonResponse
    {
        $data = $purchaseOrder->toArray();

        unset($data['amount']);

        $data['document_number'] = $this->getNextDocumentNumber(Document::BILL_TYPE);
        $data['status'] = 'draft';
        $data['issued_at'] = Date::now()->format('Y-m-d');
        $data['due_at'] = Date::now()->format('Y-m-d');
        $data['order_number'] = $purchaseOrder->document_number;
        $data['contact'] = $purchaseOrder->contact;
        $data['type'] = Document::BILL_TYPE;

        $items = [];
        foreach ($purchaseOrder->items as $item) {
            $items[] = $item;
        }

        $data['items'] = $items;

        return $this->successResponses(
            $data,
            'Purchase order converted to bill draft successfully',
            200
        );

        
    }

    public function markCancelled(Document $purchaseOrder): JsonResponse
    {
        event(new DocumentCancelled($purchaseOrder));

        return $this->successResponses(
            $purchaseOrder,
            'Purchase order marked as cancelled successfully',
            200
        );
    }

    public function emailPurchaseOrder(Document $purchaseOrder): JsonResponse
    {
        if (empty($purchaseOrder->contact_email)) {
            return $this->errorResponses(
                'Cannot send email: Contact does not have an email address',
                400
            );
        }

        $purchaseOrder->contact->notify(
            new Notification($purchaseOrder, 'purchase_order_new_vendor', true)
        );

        event(new DocumentSent($purchaseOrder));

        return $this->successResponses(
            null,
            'Email sent successfully',
            200
        );
    }


    public function printPurchaseOrder(Document $purchaseOrder): JsonResponse
    {
        $purchaseOrder = $this->preparePurchaseOrder($purchaseOrder);

        $html = view($purchaseOrder->template_path, [
            'document' => $purchaseOrder
        ])->render();

        return $this->successResponses(
            [
                'html' => $html,
            ],
            'Print view generated successfully',
            200
         );
    }


    public function pdfPurchaseOrder(Document $purchaseOrder): JsonResponse
    {
        $purchaseOrder = $this->preparePurchaseOrder($purchaseOrder);

        $html = view($purchaseOrder->template_path, [
            'document' => $purchaseOrder,
            'currency_style' => true
        ])->render();

        $pdf = app('dompdf.wrapper');
        $pdf->loadHTML($html);

        $output = $pdf->output();

        return $this->successResponses(
            [
                'file_name' => $this->getDocumentFileName($purchaseOrder),
                'pdf_base64' => base64_encode($output),
            ],
            'PDF generated successfully',
            200
        );
    }


    protected function preparePurchaseOrder(Document $purchaseOrder): Document
    {
        $purchaseOrder->template_path =
            'sales-purchase-orders::purchase_orders.print_' .
            setting('sales-purchase-orders.purchase_order.template');

        event(new DocumentPrinting($purchaseOrder));

        return $purchaseOrder;
    }



}