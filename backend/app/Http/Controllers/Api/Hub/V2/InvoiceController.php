<?php

namespace App\Http\Controllers\Api\Hub\V2;

use App\Abstracts\Http\Controller;
use App\Models\Document\Document;
use Illuminate\Http\JsonResponse;
use App\Http\Resources\InvoiceResource;
use App\Http\Requests\Document\Document as Request;
use App\Jobs\Document\CreateDocument;
use App\Jobs\Document\UpdateDocument;
use App\Jobs\Document\DeleteDocument;
use App\Events\Document\DocumentMarkedSent;
use App\Events\Document\DocumentCancelled;
use Illuminate\Http\Request as BaseRequest;


class InvoiceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api')->except(['index', 'show']);
    }

    public function index(BaseRequest $request): JsonResponse

    {
        $invoices = Document::invoice()
            ->with(['contact', 'items', 'totals'])
            ->paginate($request->get('limit', 10));

        return $this->successResponses(
            InvoiceResource::collection($invoices),
            'Invoices retrieved successfully.'
        );
    }

    public function show($id, BaseRequest $request): JsonResponse
    {
        $invoice = Document::invoice()
            ->with(['contact', 'items', 'totals', 'histories'])
            ->find($id);

        if (!$invoice) {
            return response()->json(['success' => false, 'message' => 'Invoice not found.'], 404);
        }

        return $this->successResponses(
            new InvoiceResource($invoice),
            'Invoice retrieved successfully.'
        );
    }


    public function store(Request $request): JsonResponse
    {
        $request->merge(['type' => Document::INVOICE_TYPE]);

        $input = $request->all();
        unset($input['amount'], $input['totals']);
        $request->replace($input);

        $response = $this->ajaxDispatch(new CreateDocument($request));

        if ($response['success']) {
            return $this->successResponses(
                new InvoiceResource($response['data']),
                trans('messages.success.added', ['type' => trans_choice('general.invoices', 1)])
            );
        }

        return response()->json($response, 400);
    }


    public function update($id, Request $request): JsonResponse
    {
        $invoice = Document::invoice()->find($id);

        if (!$invoice) {
            return response()->json([
                'success' => false,
                'message' => 'Invoice not found.'
            ], 404);
        }

        if (!$request->has('items') || empty($request->items)) {
            return response()->json([
                'success' => false,
                'message' => trans('messages.error.no_items')
            ], 422);
        }

        $request->merge(['type' => Document::INVOICE_TYPE]);
        $input = $request->all();
        unset($input['amount'], $input['totals']);
        $request->replace($input);

        $response = $this->ajaxDispatch(new UpdateDocument($invoice, $request));

        if ($response['success']) {
            return $this->successResponses(
                new InvoiceResource($response['data']),
                trans('messages.success.updated', ['type' => trans_choice('general.invoices', 1)])
            );
        }

        return response()->json($response, 400);
    }


    public function destroy($id): JsonResponse
    {
        $invoice = Document::invoice()->find($id);

        if (!$invoice) {
            return response()->json([
                'success' => false,
                'message' => 'Invoice not found.'
            ], 404);
        }

        $response = $this->ajaxDispatch(new DeleteDocument($invoice));

        if ($response['success']) {
            return response()->json([
                'success' => true,
                'message' => trans('messages.success.deleted', ['type' => trans_choice('general.invoices', 1)])
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $response['message']
        ], 400);
    }

    public function markSent($id): JsonResponse
    {
        $invoice = Document::invoice()->find($id);

        if (!$invoice) {
            return response()->json(['success' => false, 'message' => 'Invoice not found.'], 404);
        }

        event(new DocumentMarkedSent($invoice));

        return response()->json([
            'success' => true,
            'message' => trans('documents.messages.marked_sent', ['type' => trans_choice('general.invoices', 1)]),
            'data' => new InvoiceResource($invoice->fresh())
        ]);
    }


    public function markCancelled($id): JsonResponse
    {
        $invoice = Document::invoice()->find($id);

        if (!$invoice) {
            return response()->json(['success' => false, 'message' => 'Invoice not found.'], 404);
        }

        event(new DocumentCancelled($invoice));

        return response()->json([
            'success' => true,
            'message' => trans('documents.messages.marked_cancelled', ['type' => trans_choice('general.invoices', 1)]),
            'data' => new InvoiceResource($invoice->fresh())
        ]);
    }


}
