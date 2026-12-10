<?php

namespace Modules\CreditDebitNotes\Http\Controllers;

use App\Abstracts\Http\Controller;
use App\Models\Common\Contact;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\Document\Document;
use Illuminate\Support\Facades\Log;
class Vendors extends Controller
{
   public function bills(Request $request, Contact $vendor): JsonResponse
    {
        $bills = $vendor->bills()
            ->when($request->input('status'), function ($query, $status) {
                return $query->whereIn('status', (array) $status);
            })
            ->pluck('document_number', 'id');

        return response()->json($bills);
    }
    public function billItems(Document $bill): JsonResponse
    {
        if (empty($bill) || $bill->items->isEmpty()) {
            return response()->json([
                'bill' => [
                    'items' => []
                ]
            ]);
        }

        return response()->json([
            'bill' => [
                'items' => $bill->items->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'item_id' => $item->item_id,
                        'name' => $item->name,
                        'description' => $item->description,
                        'price' => $item->price,
                        'quantity' => $item->quantity,
                        'tax_ids' => $item->tax_ids ?? [],
                    ];
                })
            ]
        ]);
    }
}
