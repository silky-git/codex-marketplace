<?php

namespace Modules\CreditDebitNotes\Http\Controllers;

use App\Abstracts\Http\Controller;
use App\Models\Common\Contact;
use App\Models\Document\Document;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class Customers extends Controller
{
    public function invoices(Request $request, Contact $customer): JsonResponse
    {
        if (empty($customer)) {
            return response()->json([]);
        }

        $invoices = $customer->invoices()
            ->when($request->input('status'), function ($query, $status) {
                return $query->whereIn('status', $status);
            })
            ->pluck('document_number', 'id');

        return response()->json($invoices);
    }

    public function items(Document $invoice): JsonResponse
    {
        if(empty($invoice)) {
            return response()->json([]);
        }

        $items = $invoice->whereHas('items', function($q) use ($invoice){
                    $q->where('document_id',$invoice->id)->whereHas('item', function($qq){
                         $qq->whereHas('inventory',function($qqq){
                            return $qqq->where('returnable',1);
                        });
                    });
                })->get();

        

        return response()->json($items);
    }
}
