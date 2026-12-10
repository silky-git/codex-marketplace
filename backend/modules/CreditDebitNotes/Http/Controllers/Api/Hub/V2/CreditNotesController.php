<?php

namespace Modules\CreditDebitNotes\Http\Controllers\Api\Hub\V2;

use App\Abstracts\Http\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Modules\CreditDebitNotes\Models\CreditNote as Document;
use App\Http\Resources\CreditNotesResource;
use App\Jobs\Document\CreateDocument;
use App\Models\Document\Document as InvoiceDocument;
use App\Traits\Documents;
use App\Jobs\Document\UpdateDocument;
use App\Jobs\Document\DeleteDocument;
use App\Events\Document\DocumentCancelled;
use App\Events\Document\DocumentMarkedSent;



class CreditNotesController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $limit = $request->get('limit', 10);
        $search = $request->get('search');

        $query = Document::with(['contact', 'transactions', 'items', 'totals']);

        if (!empty($search)) {
            $query->where('document_number', 'like', '%' . $search . '%')
                  ->orWhere('contact_name', 'like', '%' . $search . '%');
        }

        $credit_notes = $query->latest()->paginate($limit);

        return $this->successResponses(
            CreditNotesResource::collection($credit_notes),
            'Credit notes retrieved successfully.'
        );
    }


    public function show($id): JsonResponse
    {
        $creditNote = Document::with(['contact', 'transactions', 'items', 'totals'])->find($id);

        if (!$creditNote) {
            return response()->json([
                'success' => false,
                'message' => 'Credit note not found.'
            ], 404);
        }

        if ($creditNote->totals_sorted) {
            foreach ($creditNote->totals_sorted as $total) {
                $creditNote->{$total->code} = $total->amount;
            }
        }

        if ($creditNote->credit_customer_account) {
            $creditNote->setAttribute('transactions', $creditNote->credits_transactions);
        }

        return $this->successResponses(
            new CreditNotesResource($creditNote),
            'Credit note retrieved successfully.'
        );
    }



    public function store(Request $request): JsonResponse
    {
        if (empty($request->items)) {
            return response()->json([
                'success' => false,
                'message' => trans('messages.error.no_items'),
            ], 422);
        }

        $company_id = $request->segment(1);

        if ($company_id) {
            session(['company_id' => $company_id]);
            $company = \App\Models\Common\Company::find($company_id);
            if ($company) {
                $company->makeCurrent();
            }
        }

        $get_inv_document = InvoiceDocument::withoutGlobalScopes()
            ->where('id', $request->invoice_id)
            ->first();

        if ($get_inv_document) {
            $request->request->add(['order_number' => $get_inv_document->document_number]);
            $company_id = $get_inv_document->company_id;
        }

        $request->merge([
            'company_id' => $company_id,
            'created_from' => 'core::api'
        ]);

        if (empty($company_id)) {
            return response()->json([
                'success' => false,
                'message' => 'Company context is required.',
            ], 400);
        }

        try {
            $response = $this->ajaxDispatch(new CreateDocument($request));

            if ($response['success']) {
                return $this->successResponses(
                    new CreditNotesResource($response['data']),
                    trans('messages.success.added', ['type' => trans_choice('credit-debit-notes::general.credit_notes', 1)])
                );
            }

            return response()->json([
                'success' => false,
                'message' => $response['message'] ?? 'Failed to save record.',
            ], 400);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }


    public function update(Request $request, $id): JsonResponse
    {
        $company_id = $request->segment(1);

        if ($company_id) {
            session(['company_id' => $company_id]);
            $company = \App\Models\Common\Company::find($company_id);
            if ($company) {
                $company->makeCurrent();
            }
        }

        $creditNote = Document::withoutGlobalScopes()->find($id);

        if (!$creditNote) {
            return response()->json([
                'success' => false,
                'message' => 'Credit note not found.',
            ], 404);
        }

        $request->merge([
            'company_id' => $company_id,
            'created_from' => 'core::api'
        ]);

        try {
            $response = $this->ajaxDispatch(new UpdateDocument($creditNote, $request));

            if ($response['success']) {
                return $this->successResponses(
                    new CreditNotesResource($response['data']),
                    trans('messages.success.updated', ['type' => trans_choice('credit-debit-notes::general.credit_notes', 1)])
                );
            }

            return response()->json([
                'success' => false,
                'message' => $response['message'] ?? 'Failed to update record.',
            ], 400);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function destroy(Request $request, $id): JsonResponse
    {
        $company_id = $request->segment(1);
        if ($company_id) {
            $company = \App\Models\Common\Company::find($company_id);
            if ($company) { $company->makeCurrent(); }
        }

        $creditNote = Document::withoutGlobalScopes()->find($id);

        if (!$creditNote) {
            return response()->json(['success' => false, 'message' => 'Record not found.'], 404);
        }

        try {
            $response = (new DeleteDocument($creditNote))->handle();

            if ($response) {
                return response()->json([
                    'success' => true,
                    'message' => trans('messages.success.deleted', ['type' => trans_choice('credit-debit-notes::general.credit_notes', 1)]),
                ]);
            }

            return response()->json(['success' => false, 'message' => 'Failed to delete.'], 400);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }


    public function markSent(Request $request, $id): JsonResponse
    {
        $company_id = $request->segment(1);
        if ($company_id) {
            $company = \App\Models\Common\Company::find($company_id);
            if ($company) { $company->makeCurrent(); }
        }

        $creditNote = Document::withoutGlobalScopes()->find($id);

        if (!$creditNote) {
            return response()->json(['success' => false, 'message' => 'Record not found.'], 404);
        }

        event(new DocumentMarkedSent($creditNote));

        $message = trans('documents.messages.marked_sent', ['type' => trans_choice('credit-debit-notes::general.credit_notes', 1)]);

        return $this->successResponses(new CreditNotesResource($creditNote), $message);
    }

    public function markCancelled(Request $request, $id): JsonResponse
    {
        $company_id = $request->segment(1);
        if ($company_id) {
            $company = \App\Models\Common\Company::find($company_id);
            if ($company) {
                $company->makeCurrent();
            }
        }

        $creditNote = Document::withoutGlobalScopes()->find($id);

        if (!$creditNote) {
            return response()->json([
                'success' => false,
                'message' => 'Credit note not found.'
            ], 404);
        }

        try {
            event(new DocumentCancelled($creditNote));

            $message = trans('documents.messages.marked_cancelled', [
                'type' => trans_choice('credit-debit-notes::general.credit_notes', 1)
            ]);

            return $this->successResponses(new CreditNotesResource($creditNote), $message);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }


}
