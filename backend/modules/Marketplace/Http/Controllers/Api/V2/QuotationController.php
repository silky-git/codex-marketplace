<?php

namespace Modules\Marketplace\Http\Controllers\Api\V2;

use App\Abstracts\Http\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Modules\Estimates\Models\Estimate as Document;
use Modules\SalesPurchaseOrders\Models\SalesOrder\Model as SalesOrder;
use App\Utilities\Date;
use DB;
use App\Jobs\Document\CreateDocument;
use App\Models\Common\Company;
use App\Models\Common\Contact;
use App\Models\Common\Item;
use App\Models\Setting\Category;
use App\Traits\Documents;
use Illuminate\Support\Facades\Auth;

class QuotationController extends Controller
{

    use Documents;


    public function index(Request $request, $company_id): JsonResponse
    {
        $operator = auth('api')->user();
        $email = $operator ? $operator->email : '';

        $contact_ids = Contact::withoutGlobalScope('App\Scopes\Company')
            ->where('email', $email)
            ->pluck('id')
            ->toArray();

        $quotations = Document::withoutGlobalScopes()
            ->estimate()
            ->when(request()->has('is_rfq') && request()->boolean('is_rfq'), function ($q) use ($contact_ids) {
                $q->whereIn('contact_id', $contact_ids);
            }, function ($q) use ($company_id) {
                $q->where('company_id', $company_id);
            })
            ->with(['contact'])
            ->collect(['document_number' => 'desc']);

        // Only modify when ?is_rfq=true is sent
        if ($request->boolean('is_rfq')) {
            $quotations->transform(function ($doc) {
                if (!empty($doc->document_number)) {
                    // Replace only prefix EST- with RFQ-
                    $doc->document_number = preg_replace('/^[^-]+-/', 'RFQ-', $doc->document_number);
                }
                return $doc;
            });
        }

        return response()->json([
            'success' => true,
            'data' => $quotations
        ]);
    }


    public function show($company_id, $id): JsonResponse
    {
        $operator = auth('api')->user();
        $email = $operator ? $operator->email : '';

        $contact_ids = \App\Models\Common\Contact::withoutGlobalScope('App\Scopes\Company')
            ->where('email', $email)
            ->pluck('id')
            ->toArray();

        $estimateModel = Document::withoutGlobalScopes()
            ->estimate()
            ->when(request()->has('is_rfq') && request()->boolean('is_rfq'), function ($q) use ($contact_ids) {
                $q->whereIn('contact_id', $contact_ids);
            }, function ($q) use ($company_id) {
                $q->where('company_id', $company_id);
            })
            ->findOrFail($id);

        $document_number = request()->has('is_rfq') && request()->boolean('is_rfq')
            ? preg_replace('/^[^-]+-/', 'RFQ-', $estimateModel->document_number)
            : $estimateModel->document_number;

        $estimate = $estimateModel->toArray();
        $estimate['document_number'] = $document_number;

        $locale = app()->getLocale();

        $estimate['items'] = \DB::table('document_items as di')
            ->where('di.document_id', $id)
            ->selectRaw("
        di.*,
        COALESCE(
            JSON_UNQUOTE(JSON_EXTRACT(di.name, '$.\"$locale\"')),
            JSON_UNQUOTE(JSON_EXTRACT(di.name, '$.\"en-GB\"'))
        ) as name
    ")
            ->get();
        $estimate['totals'] = \DB::table('document_totals')->where('document_id', $id)->get();

        foreach ($estimate['totals'] as $total) {
            $estimate[$total->code] = $total->amount;
        }

        return response()->json([
            'success' => true,
            'data' => $estimate
        ]);
    }

    public function accept($company_id, $id): JsonResponse
    {
        $user = auth('api')->user();

        $estimate = Document::withoutGlobalScopes()->findOrFail($id);

        if ($estimate->type !== 'estimate') {
            return response()->json([
                'success' => false,
                'message' => "This document is not a quotation."
            ], 400);
        }

        if (in_array($estimate->status, ['accepted', 'rejected', 'converted'])) {
            return response()->json([
                'success' => false,
                'message' => "This quotation is already {$estimate->status} and cannot be changed."
            ], 400);
        }

        if ($estimate->due_at && \Illuminate\Support\Carbon::parse($estimate->due_at)->endOfDay()->isPast()) {
            return response()->json([
                'success' => false,
                'message' => "This quotation has expired."
            ], 400);
        }
        //  get items  from the table
        $items = \DB::table('document_items')->where('document_id', $id)->get();

        if ($items->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No items found for this quotation.'
            ], 400);
        }

        return \DB::transaction(function () use ($estimate, $items, $user, $company_id) {
            $estimate->status = 'accepted';
            $estimate->save();

            foreach ($items as $item) {
                \DB::table('carts')->updateOrInsert(
                    [
                        'user_id' => $user ? $user->id : $estimate->created_by,
                        'item_id' => $item->item_id,
                    ],
                    [
                        'reference'  => $estimate->document_number,
                        'quantity'   => $item->quantity,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }

            \App\Models\Document\DocumentHistory::create([
                'company_id'  => $company_id,
                'type'        => 'estimate',
                'document_id' => $estimate->id,
                'status'      => 'accepted',
                'notify'      => 0,
                'description' => 'Buyer accepted quotation. Items added to Marketplace cart.',
                'created_by'  => $user ? $user->id : $estimate->created_by,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Quotation Accepted. Items have been added to your cart.'
            ]);
        });
    }


    public function reject($company_id, $id): JsonResponse
    {
        $estimate = Document::withoutGlobalScopes()->findOrFail($id);

        if (in_array($estimate->status, ['accepted', 'rejected', 'converted'])) {
            return response()->json([
                'success' => false,
                'message' => "This quotation is already {$estimate->status} and cannot be changed."
            ], 400);
        }

        $user = auth('api')->user();
        $estimate->status = 'rejected';
        $estimate->save();

        \App\Models\Document\DocumentHistory::create([
            'company_id'  => $company_id,
            'type'        => 'estimate',
            'document_id' => $estimate->id,
            'status'      => 'rejected',
            'notify'      => 0,
            'description' => 'Buyer rejected the quotation.',
            'created_by'  => $user ? $user->id : $estimate->created_by,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Quotation has been rejected.'
        ]);
    }



    public function requestQuotation(Request $request)
    {
        $validated = $request->validate([
            'item_id' => 'required|exists:items,id',
            'quantity' => 'required|integer|min:1',
            'company_id' => 'required|exists:companies,id',
            'delivery_date' => 'nullable|date',
        ]);

        $item = Item::allCompanies()->enabled()->findOrFail($validated['item_id']);

        if (!$item->enabled || $item->company_id != $validated['company_id']) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found or not available from this vendor.',
                'data' => [],
            ], 404);
        }

        $vendorCompany = Company::findOrFail($validated['company_id']);
        $user = Auth::user();

        $contact = $this->getOrCreateContact($vendorCompany, $user);
        $category = $this->getOrCreateCategory($vendorCompany);

        $name = $item->getTranslations('name') ?? ['en-GB' => $item->name, 'ar-SA' => $item->name];

        $payload = [
            'type' => 'estimate',
            'company_id' => $vendorCompany->id,
            'document_number' => $this->getNextDocumentNumber('estimate'),
            'status' => 'draft',
            'issued_at' => now()->format('Y-m-d'),
            'due_at' => $validated['delivery_date'] ?? now()->addDays(7)->format('Y-m-d'),
            'currency_code' => $vendorCompany->currency_code ?? 'SAR',
            'currency_rate' => 1,
            'category_id' => $category->id,
            'contact_id' => $contact->id,
            'contact_name' => $contact->name,
            'contact_email' => $contact->email,
            'items' => [
                [
                    'item_id' => $item->id,
                    'name' => $name,
                    'description' => $item->description,
                    'quantity' => $validated['quantity'],
                    'price' => $item->sale_price,
                    'discount' => 0,
                    'discount_type' => 'none',
                ]
            ],
        ];


        $response = $this->ajaxDispatch(new CreateDocument($payload));

        if ($response['success']) {
            return response()->json([
                'success' => true,
                'message' => 'Quotation request submitted successfully! The vendor will review and send an estimate.',
                'data' => [
                    'id' => $response['data']->id,
                    'document_number' => $response['data']->document_number,
                    'status' => $response['data']->status,
                    'issued_at' => $response['data']->issued_at->format('Y-m-d H:i:s'),
                ],
            ], 201);
        }

        return response()->json([
            'success' => false,
            'message' => $response['message'] ?? 'Failed to create quotation request.',
            'data' => [],
        ], 400);
    }

    private function getOrCreateContact(Company $vendorCompany, $user)
    {
        $contactName = $user ? $user->name : 'Marketplace Customer';
        $contactEmail = $user ? $user->email : 'customer@marketplace.come';

        $contact = Contact::withoutGlobalScope('App\Scopes\Company')
            ->where('company_id', $vendorCompany->id)
            ->where('email', $contactEmail)
            ->first();

        if (!$contact) {
            $contact = Contact::create([
                'company_id' => $vendorCompany->id,
                'name' => $contactName,
                'email' => $contactEmail,
                'type' => 'customer',
                'enabled' => true,
                'currency_code' => $vendorCompany->currency_code ?? 'SAR',
            ]);
        }

        return $contact;
    }

    private function getOrCreateCategory(Company $vendorCompany)
    {
        $category = Category::withoutGlobalScope('App\Scopes\Company')
            ->where('company_id', $vendorCompany->id)
            ->where('type', 'income')
            ->first();

        if (!$category) {
            $category = Category::create([
                'company_id' => $vendorCompany->id,
                'name' => 'Sales',
                'type' => 'income',
                'enabled' => true,
            ]);
        }

        return $category;
    }
}
