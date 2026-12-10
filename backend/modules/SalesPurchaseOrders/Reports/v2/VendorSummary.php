<?php

namespace Modules\SalesPurchaseOrders\Reports\v2;

use App\Abstracts\V2\Report;
use App\Models\Common\Contact;
use App\Models\Document\Document;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;
use function Aws\map;

class VendorSummary extends Report
{

    public $default_name = 'sales-purchase-orders::general.vendor_report';

    public function getData()
    {
        $tableFormat = $this->getReportData();
        return [
            "statistics" => 0,
            "table" => $tableFormat['data'],
            "count" => $tableFormat['count'],
            "chart" => 0,
            'filters' => [],
            'name' => trans($this->default_name),
        ];
    }

    private function getReportData(): array
    {
        $per_page = request()->get('per_page') ?? 10;

        $startDate = request()->filled('start_date') ? request()->start_date : Carbon::now()->startOfMonth()->format('Y-m-d');
        $endDate = request()->filled('end_date') ? request()->end_date : Carbon::now()->endOfMonth()->format('Y-m-d');

        $startDateTime = '00:00:00';
        $endDateTime = '23:59:59';

        $startDate = $startDate . ' ' . $startDateTime;
        $endDate = $endDate . ' ' . $endDateTime;

        $data = Contact::vendor()
            ->withCount([
                'documents as documents_bill_count' => fn ($q) => $q->where('type', 'bill')->where('status', '!=', 'draft'),
                'documents as documents_debit_note_count' => fn ($q) => $q->where('type', 'debit-note'),
                'items as items_debit_note_count' => fn ($q) => $q->where('documents.type', 'debit-note'),
                'items'
            ])
            ->withSum([
                'doc_transactions as doc_transactions_sum_expense' => fn ($q) => $q->where('transactions.type', 'expense')
            ], 'amount')
            ->withSum([
                'doc_transactions as doc_transactions_sum_debit_note' => fn ($q) => $q->where('transactions.type', 'debit_note_refund')
            ], 'amount')
            ->withSum(['documents' => fn ($q) => $q->whereNot('documents.type', 'debit-note')], 'amount')
            ->withSum([
                'items as items_sum_debit_note' => fn ($q) => $q->where('document_items.type', 'debit-note')
            ], 'quantity')
            ->withSum([
                'items as items_sum_quantity' => fn ($q) => $q->where('document_items.type', '!=', 'debit-note')
            ], 'quantity')
            ->whereHas('documents', function (Builder $q) use ($startDate, $endDate) {
                return $q->whereBetween('issued_at', [$startDate, $endDate])
                    ->where(function ($query) {
                        $query->where('type', 'bill')
                            ->orWhere('type', 'debit-note');
                    });
            })->with([
                'documents' => function ($q) use ($startDate, $endDate) {
                    return $q->whereBetween('issued_at', [$startDate, $endDate]);
                },
                'doc_transactions'
            ])
            ->paginate($per_page)->through(function ($item) {
                $paid_amount_expense = $item->doc_transactions_sum_expense ?? 0;
                $paid_amount_debit_note = $item->doc_transactions_sum_debit_note ?? 0;
                $total_payment_req = $item->documents_sum_amount ?? 0;
                $due_payment = $total_payment_req - $paid_amount_expense - $paid_amount_debit_note;
                return [
                    'vendors_name' => $item->name,
                    'total_orders' => $item->documents_bill_count,
                    'total_items' => $item->items_sum_quantity,
                    'return_items' => $item->items_sum_debit_note,
                    'paid_amount' => round($paid_amount_expense, 2),
                    'due_payment' => round($due_payment, 2),
                    'balance' => 0
                ];
            });

        return [
            'data' => collect($data)->merge([
                'headers' => $this->getTableHeader(),
                'total_pages' => $data->total() / $per_page
            ]),
            'count' => $data->total(),
        ];
    }

    public function getTableHeader()
    {
        return [
            [
                "title" => trans('sales-purchase-orders::general.vendors_name'),
                "value" => "vendors_name",
            ],
            [
                "title" => trans('sales-purchase-orders::general.total_orders'),
                "value" => "total_orders",
            ],
            [
                "title" => trans('sales-purchase-orders::general.total_items'),
                "value" => "total_items",
            ],
            [
                "title" => trans('sales-purchase-orders::general.return_items'),
                "value" => "return_items",
            ],
            [
                "title" => trans('sales-purchase-orders::general.paid_amount'),
                "value" => "paid_amount",
            ],
            [
                "title" => trans('sales-purchase-orders::general.due_payment'),
                "value" => "due_payment",
            ],
            [
                "title" => trans('sales-purchase-orders::general.balance'),
                "value" => "balance",
            ],
        ];
    }

    public function getCategory()
    {
        return 'vendor';
    }
}
