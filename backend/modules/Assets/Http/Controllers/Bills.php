<?php

namespace Modules\Assets\Http\Controllers;

use App\Abstracts\Http\Controller;
use App\Models\Document\Document;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class Bills extends Controller
{
    public function __construct()
    {
        //
    }

    public function index(Request $request): JsonResponse
    {
        $bills = Document::bill()
            ->select(['id', 'document_number as display_name'])
            ->usingSearchString($request->get('search'))
            ->get();

        return response()->json(['data' => $bills]);
    }

    public function show(Document $bill): JsonResponse
    {
        $bill->issued_at = Carbon::parse($bill->issued_at)->format('Y-m-d');
        $bill->amount = number_format($bill->amount, 2, '.', '');
        return response()->json([
            'data' => $bill,
        ]);
    }
}
