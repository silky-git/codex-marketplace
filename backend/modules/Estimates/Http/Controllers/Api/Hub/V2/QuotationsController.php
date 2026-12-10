<?php

namespace Modules\Estimates\Http\Controllers\Api\Hub\V2;

use App\Abstracts\Http\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request as BaseRequest;
use Modules\Estimates\Http\Requests\Estimate as QuotationRequest;
use Modules\Estimates\Models\Estimate as Document;
use App\Jobs\Document\CreateDocument;
use App\Jobs\Document\UpdateDocument;
use App\Jobs\Document\DeleteDocument;
use App\Http\Resources\QuotationResource;
use App\Traits\Documents;


class QuotationsController extends Controller
{

    use Documents;

    public function index()
    {
        $search = request('search');

        $query = Document::estimate()->with(['contact', 'items', 'totals']);

        if ($search && !empty(trim($search))) {
            $lowerSearch = strtolower(trim($search, ' "\''));
            $query->where(function($q) use ($lowerSearch) {
                $q->where('document_number', 'LIKE', '%' . $lowerSearch . '%')
                  ->orWhereHas('contact', function($sub) use ($lowerSearch) {
                      $sub->where('name', 'LIKE', '%' . $lowerSearch . '%');
                  });
            });
        }

        $limit = (int) request()->get('limit', setting('default.list_limit', '25'));
        $estimates = $query->paginate($limit);

        return QuotationResource::collection($estimates)->additional(['message' => 'Quotations retrieved successfully.']);
    }

    public function store(QuotationRequest $request)
    {
        $response = $this->ajaxDispatch(new CreateDocument($request));

        if ($response['success']) {
            $estimate = $response['data'];
            $estimate->load(['contact', 'items', 'totals']);

            return $this->successResponses(
                new QuotationResource($estimate),
                'Quotation created successfully.',
                201
            );
        }

        return $this->errorResponses($response['message']);
    }

    public function show($id)
    {
        $estimate = Document::estimate()->with(['contact', 'items', 'transactions', 'totals'])->find($id);

        if (!$estimate) {
            return $this->notFoundResponse('Quotation not found.');
        }

        return new QuotationResource($estimate);
    }


    public function update($id, BaseRequest $baseRequest)
    {
        $estimate = Document::estimate()->find($id);

        if (!$estimate) {
            return $this->notFoundResponse('Quotation not found.');
        }

        $request = QuotationRequest::createFrom($baseRequest);
        $request->setContainer(app())->setMethod('PATCH');

        $request->route()->setParameter('estimate', $estimate);

        $request->merge(['id' => $id]); // Inject ID for unique checks if needed
        $request->validateResolved();

        $response = $this->ajaxDispatch(new UpdateDocument($estimate, $request));

        if ($response['success']) {

            $estimate = $response['data'];
            $estimate->load(['contact', 'items', 'totals']);

            return $this->successResponses(
                new QuotationResource($estimate),
                'Quotation updated successfully.'
            );
        }

        return $this->errorResponses($response['message']);
    }


    public function destroy($id)
    {
        $estimate = Document::estimate()->find($id);

        if (!$estimate) {
            return $this->notFoundResponse('Quotation not found.');
        }

        $response = $this->ajaxDispatch(new DeleteDocument($estimate));

        if ($response['success']) {
            return $this->successResponses(null, 'Quotation deleted successfully.');
        }

        return $this->errorResponses($response['message']);
    }


    public function convertToInvoice($id)
    {
        $estimate = Document::estimate()->with(['contact', 'items', 'totals'])->find($id);

        if (!$estimate) {
            return $this->notFoundResponse('Quotation not found.');
        }

        $data = $estimate->toArray();

        unset($data['id'], $data['amount']);

        $data['type']            = Document::INVOICE_TYPE;
        $data['document_number'] = $this->getNextDocumentNumber(Document::INVOICE_TYPE);
        $data['order_number']    = $estimate->document_number;
        $data['status']          = 'draft';
        $data['issued_at']       = now()->format('Y-m-d');
        $data['due_at']          = now()->format('Y-m-d');

        return $this->successResponses(new QuotationResource($estimate->fill($data)), 'Quotation data prepared for Invoice.');
    }


    public function convertToSalesOrder($id)
    {
        $estimate = Document::estimate()->with(['contact', 'items', 'totals'])->find($id);

        if (!$estimate) {
            return $this->notFoundResponse('Quotation not found.');
        }

        $data = $estimate->toArray();

        unset($data['id'], $data['amount']);

        $type = defined('SalesOrder::TYPE') ? SalesOrder::TYPE : 'sales-order';

        $data['type']            = $type;
        $data['document_number'] = $this->getNextDocumentNumber($type);
        $data['order_number']    = $estimate->document_number;
        $data['status']          = 'draft';
        $data['issued_at']       = now()->format('Y-m-d');
        $data['due_at']          = now()->format('Y-m-d');

        return $this->successResponses(new QuotationResource($estimate->fill($data)), 'Quotation data prepared for Sales Order.');
    }

    public function markSent($id)
    {
        $estimate = Document::estimate()->findOrFail($id);

        event(new \App\Events\Document\DocumentSent($estimate));

        return $this->successResponses(null, 'Quotation marked as sent.');
    }

    public function markApproved($id)
    {
        $estimate = Document::estimate()->findOrFail($id);

        event(new \Modules\Estimates\Events\Approved($estimate));

        return $this->successResponses(null, 'Quotation marked as approved.');
    }

    public function markRefused($id)
    {
        $estimate = Document::estimate()->findOrFail($id);

        event(new \Modules\Estimates\Events\Refused($estimate));

        return $this->successResponses(null, 'Quotation marked as refused.');
    }
}
