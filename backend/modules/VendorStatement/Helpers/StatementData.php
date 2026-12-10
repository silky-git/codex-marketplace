<?php

namespace Modules\VendorStatement\Helpers;

use App\Models\Banking\Transaction;
use App\Models\Document\Document;

class StatementData
{
    public static function getStatementSummary($vendor, $dateFrom, $dateUntil)
    {

        $billsQuery = Document::with('transactions')
            ->where('contact_id', $vendor->id)
            ->whereNotIn('status', ['draft', 'cancelled']);

        $transactionQuery = Transaction::with('category')
            ->where('contact_id', $vendor->id);


        $summary['total_value'] = $billsQuery
            ->clone()
            ->whereBetween('issued_at', [$dateFrom . " 00:00:00", $dateUntil . " 23:59:59"])
            ->sum('documents.amount');

        $summary['total_paid'] = $transactionQuery
            ->clone()
            ->whereBetween('paid_at', [$dateFrom . " 00:00:00", $dateUntil . " 23:59:59"])
            ->sum('transactions.amount');

        $openingValue = $billsQuery
            ->clone()
            ->where('issued_at', "<=", $dateFrom . " 00:00:00",)
            ->sum('documents.amount');

        $openingPaid = $transactionQuery
            ->clone()
            ->where('paid_at', "<=", $dateFrom . " 00:00:00")
            ->sum('transactions.amount');

        $summary['opening_balance'] = $openingValue - $openingPaid;
        $summary['closing_balance'] = $summary['total_value'] - $summary['total_paid'] + $summary['opening_balance'];
        return $summary;

    }

    public static function getStatementItems($vendor, $dateFrom, $dateUntil, $openingBalance)
    {
        $bills = Document::with('transactions')
            ->where('contact_id', $vendor->id)
            ->whereNotIn('status', ['draft', 'cancelled'])
            ->whereBetween('issued_at', [$dateFrom . " 00:00:00", $dateUntil . " 23:59:59"])
            ->get();

        $transactions = Transaction::with('category')
            ->where('contact_id', $vendor->id)
            ->whereBetween('paid_at', [$dateFrom . " 00:00:00", $dateUntil . " 23:59:59"])
            ->get();

        return collect()
            ->merge($bills->map(function (Document $bill) use (&$balance) {
                return [
                    'date' => $bill->issued_at->format('Y-m-d'),
                    'document_number' => $bill->document_number,
                    'amount_paid' => 0,
                    'amount_value' => $bill->amount,
                    'currency_code' => $bill->currency_code,
                    'amount_default' => $bill->getAmountConvertedToDefault(),
                ];
            }))
            ->merge($transactions->map(function (Transaction $transaction) use (&$balance) {
                return [
                    'date' => $transaction->paid_at->format('Y-m-d'),
                    'document_number' => $transaction->number,
                    'amount_paid' => $transaction->amount,
                    'amount_value' => 0,
                    'currency_code' => $transaction->currency_code,
                    'amount_default' => $transaction->getAmountConvertedToDefault(),
                ];
            }))
            ->sortBy('date')
            ->map(function ($item) use (&$balance) {

                $balance += ($item['amount_value'] - $item['amount_paid']);
                $item['balance_after'] = $balance;
                return $item;
            });
    }
}
