<?php

namespace Modules\Warehouse\Http\Controllers\Api;

use App\Abstracts\Http\ApiController;
use App\Models\Document\Document;
use App\Models\Document\DocumentItem;
use Modules\Warehouse\Traits\MobileApiResponse;
use App\Traits\Modules;

class Bills extends ApiController
{
    use MobileApiResponse, Modules;

    # Bills Base Query
    private function baseQuery(): \GeneaLabs\LaravelModelCaching\CachedBuilder
    {
        return Document::query()
            ->where('company_id', company_id())
            ->bill();
    }

    # Bill Items with bill status Base Query
    private function baseItemsWithStatusQuery(string $status): \GeneaLabs\LaravelModelCaching\CachedBuilder
    {
        return DocumentItem::query()
            ->where('company_id', company_id())
            ->bill()
            ->whereHas('document', function ($query) use ($status) {
                $query->where('status', $status);
            });
    }

    # Get all warehouse bills
    public function index()
    {
        ## Get Bills
        $bills = $this
            ->baseQuery();

        ## Filter by warehouse_id if available
        if (request()->has('warehouse_id') && $this->moduleIsEnabled('inventory')) {
            $warehouse_id = (int) request()->query('warehouse_id');

            $bills = $bills->whereHas('items', function ($query) use ($warehouse_id) {
                $query->whereHas('item', function ($query) use ($warehouse_id) {
                    $query->whereHas('bin_location_inventory_items', function ($query) use ($warehouse_id) {
                        $query->whereHas('bin', function ($query) use ($warehouse_id) {
                            $query->where('warehouse_id', $warehouse_id);
                        });
                    });
                });
            });
        }

        ## Return bills collection
        $bills = $bills->with('contact', 'transactions')
            ->collect(['issued_at' => 'desc']);

        $metrics = [
            'draft' => $this->baseItemsWithStatusQuery('draft')->sum('total'),
            'open' => $this->baseItemsWithStatusQuery('open')->sum('total'),
            'overdue' => $this->baseItemsWithStatusQuery('overdue')->sum('total')
        ];

        ## Response
        return $this->JsonResponse(
            $state = true,
            $message = $this->translationsViaReqKey('warehouse::api.data_fetched'),
            $code = 200,
            $data = [
                'bills' => $bills,
                'metrics' => $metrics
            ]
        );
    }

    # Get bill details
    public function show($bill_id)
    {
        ## Main Query
        $bill_query = $this->baseQuery()->where('id', $bill_id);

        ## Not Found
        if ($bill_query->doesntExist()) {
            return $this->JsonResponse(
                $state = false,
                $message = $this->translationsViaReqKey('warehouse::api.not_found'),
                $code = 404,
                $data = null,
                $error = $this->translationsViaReqKey('warehouse::api.not_found')
            );
        }

        ## Get Bill
        $bill = $bill_query->first()->load('items');

        ## Response
        return $this->JsonResponse(
            $state = true,
            $message = $this->translationsViaReqKey('warehouse::api.data_fetched'),
            $code = 200,
            $data = ['bill' => $bill]
        );
    }

    # Mark Bill as Recieved
    public function markReceived($bill_id)
    {
        ## Main Query
        $bill_query = $this->baseQuery()->where('id', $bill_id);

        ## Not Found
        if ($bill_query->doesntExist()) {
            return $this->JsonResponse(
                $state = false,
                $message = $this->translationsViaReqKey('warehouse::api.not_found'),
                $code = 404,
                $data = null,
                $error = $this->translationsViaReqKey('warehouse::api.not_found')
            );
        }

        ## Get Bill
        $bill = $bill_query->first();

        ## Mark as recieved
        event(new \App\Events\Document\DocumentReceived($bill));

        ## Response
        return $this->JsonResponse(
            $state = true,
            $message = $this->translationsViaReqKey('documents.messages.marked_received', ['type' => trans_choice('general.bills', 1)]),
            $code = 200,
            $data = null
        );
    }
}
