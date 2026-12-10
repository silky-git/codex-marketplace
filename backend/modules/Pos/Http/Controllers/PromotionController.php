<?php

namespace Modules\Pos\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Modules\Pos\Http\Resources\PosLastOrderResource;
use Modules\Pos\Jobs\CreateOrder;
use App\Abstracts\Http\Controller;
use Illuminate\Support\Facades\URL;
use App\Jobs\Document\DeleteDocument;
use Illuminate\Http\RedirectResponse;
use Modules\Pos\Models\Order as Document;
use App\Events\Document\DocumentCancelled;
use App\Models\Common\Item;
use Modules\Pos\Http\Requests\StorePromotionRequest;
use Modules\Pos\Jobs\CreateSalePromotion;
use Modules\Pos\Jobs\DeleteSalePromotion;
use Modules\Pos\Jobs\UpdateSalePromotion;
use Modules\Pos\Models\SalesPromotion;
use Modules\Pos\Models\SalesPromotionDay;
use Modules\Pos\Models\SalesPromotionItem;
use Modules\Pos\Services\DeliverectService;
use Picqer\Barcode\BarcodeGeneratorPNG;

class PromotionController extends Controller
{
    protected $weekDays;

    public function __construct()
    {
        $this->weekDays = ['sunday' => 'sunday', 'monday' => 'monday', 'tuesday' => 'tuesday', 'wednesday' => 'wednesday', 'thursday' => 'thursday', 'friday' => 'friday', 'saturday' => 'saturday'];
    }

    public function index()
    {
        $promotions = SalesPromotion::with('salePromotionDays')->collect();

        return $this->response('pos::promotions.index', compact('promotions'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $items = Item::orderBy('name')->pluck('name', 'id')->take(10);
        $weekDays = $this->weekDays;
        return view('pos::promotions.create', compact('items', 'weekDays'));
    }

    public function store(StorePromotionRequest $request): JsonResponse
    {

        $response = $this->ajaxDispatch(new CreateSalePromotion($request));

        if ($response['success']) {
            $response['redirect'] = route('pos.promotions.index');

            $message = trans('messages.success.added', ['type' => trans_choice('pos::general.promotions', 1)]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('pos.promotions.create');

            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    public function edit($salePromotionID)
    {
        $salePromotion = SalesPromotion::find($salePromotionID);
        $items = Item::orderBy('name')->pluck('name', 'id');
        $weekDays = $this->weekDays;
        $currentPromotionItems = $salePromotion->salePromotionItems()->pluck('item_id');
        $currentPromotionDays = $salePromotion->salePromotionDays()->pluck('day');
        return view('pos::promotions.edit', compact('salePromotion', 'currentPromotionItems', 'items', 'weekDays', 'currentPromotionDays'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  Promotion $promotion
     * @param  StorePromotionRequest $request
     *
     * @return Response
     */
    public function update($salePromotionID, StorePromotionRequest $request)
    {
        $salePromotion = SalesPromotion::find($salePromotionID);
        $response = $this->ajaxDispatch(new UpdateSalePromotion($salePromotionID, $request));
        if ($response['success']) {
            $response['redirect'] = route('pos.promotions.index');

            $message = trans('messages.success.updated', ['type' => $salePromotion->type]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('pos.promotions.edit', $salePromotion->id);

            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    public function destroy($salePromotionID): JsonResponse
    {
        $response = $this->ajaxDispatch(new DeleteSalePromotion($salePromotionID));

        $response['redirect'] = route('pos.promotions.index');

        if ($response['success']) {
            $message = trans('messages.success.deleted', ['type' => trans_choice('pos::general.promotion', 1)]);

            flash($message)->success();
        } else {
            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }
}
