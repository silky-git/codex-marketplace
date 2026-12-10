<?php

namespace Modules\Pos\Models;

use App\Abstracts\Model;
use App\Models\Document\Document;

class CashRegisterTransaction extends Model
{
    protected $table = 'cash_register_transactions';

    protected $appends = ['cash_income_amount', 'card_income_amount', 'cash_expense_amount', 'card_expense_amount', 'refund_amount','discount'];

    protected $fillable = [
        'cash_registers_id',
        'amount',
        'transaction_id',
        'document_id',
        'type',
    ];

    public function cash_register()
    {
        return $this->belongsTo('Modules\Pos\Models\CashRegister', 'cash_registers_id');
    }

    public function payments()
    {
        return $this->transaction();
    }

    public function transaction()
    {
        return $this->belongsTo('App\Models\Banking\Transaction', 'transaction_id');
    }

    public function document()
    {
        return $this->belongsTo(Document::class, 'document_id');
    }


    /**
     * Get sum cash amount.
     *
     */
    public function getCashIncomeAmountAttribute()
    {
        $cash_income_amount = $this->transaction()->where('payment_method', 'offline-payments.cash.1')->where('type', '=', 'income')->sum('amount');

        return $cash_income_amount;
    }

    public function getDiscountAttribute()
    {
        $discount = $this->document()
            ->withSum(['totals' => function ($query) {
                $query->where('code', 'discount');
            }], 'document_totals.amount')
            ->first();
        return $discount? $discount->totals_sum_document_totalsamount : 0;
    }
    /**
     * Get the sum card amount.
     *
     */
    public function getCardIncomeAmountAttribute()
    {
        $card_income_amount = $this->transaction()->where('payment_method', 'offline-payments.bank_card.pos')->where('type', '=', 'income')->sum('amount');

        return $card_income_amount;
    }

    /**
     * Get the sum cash change amount.
     *
     */
    public function getCashExpenseAmountAttribute()
    {
        $cash_expense_amount = $this->transaction()->where('payment_method', 'offline-payments.cash.1')->where('type', '=', 'expense')->sum('amount');

        return $cash_expense_amount;
    }

    /**
     * Get the sum card change amount.
     *
     */
    public function getCardExpenseAmountAttribute()
    {
        $card_expense_amount = $this->transaction()->where('payment_method', 'offline-payments.bank_card.pos')->where('type', '=', 'expense')->sum('amount');

        return $card_expense_amount;
    }

    /**
     * Get the sum refund amount.
     *
     */
    public function getRefundAmountAttribute()
    {
        if(CashRegister::getCurrentShift()){
            $refund_amount = CashRegister::getCurrentShift()->cashRegisterTransaction()->where('type', '=', 'credit_note_refund')->sum('amount');
        }else{
            $refund_amount = 0;
        }

        return $refund_amount;
    }

}
