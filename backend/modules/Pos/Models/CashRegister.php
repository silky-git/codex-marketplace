<?php

namespace Modules\Pos\Models;

use App\Abstracts\Model;
use Illuminate\Support\Facades\Auth;

class CashRegister extends Model
{
    protected $table = 'cash_registers';

    protected $appends = ['total_close_amount', 'totals_amount'];

    const STATUS_OPEN = 'open';
    const STATUS_CLOSE = 'close';

    protected $dates = ['closed_at'];

    protected $fillable = [
        'user_id',
        'status',
        'closed_at',
        'closing_amount',
        'closing_notes',
        'warehouse_id',
        'company_id',
        'created_by'
    ];


    public function user()
    {
        return $this->belongsTo('App\Models\Auth\User', 'user_id');
    }

    public function warehouse()
    {
        return $this->belongsTo('Modules\Inventory\Models\Warehouse', 'warehouse_id');
    }

    public function company()
    {
        return $this->belongsTo('App\Models\Setting\Company', 'company_id');
    }

    public function cashRegisterTransaction()
    {
        return $this->hasMany('Modules\Pos\Models\CashRegisterTransaction', 'cash_registers_id')->with('document');
    }


    /**
     * Scope Open.
     *
     * @return
     */
    public function scopeOpen($query)
    {
        return $query->where('user_id', Auth::user()->id)->where('status', 'open');
    }

    /**
     * Get the opened register.
     *
     * @return
     */
    public static function getCurrentShift()
    {
        return (new static)->where('user_id', Auth::user()->id)->where('status', 'open')->first();
    }

    /**
     * Get total close amount.
     *
     * @return
     */
    public function getTotalCloseAmountAttribute()
    {
        $collection = collect($this->cashRegisterTransaction()->get()->toArray());
        $total_close_amount = $collection->sum(function($raw){
            return ($raw['cash_income_amount'] + $raw['card_income_amount']) - ($raw['cash_expense_amount'] + $raw['card_expense_amount']);
        });

        return $total_close_amount;
    }

    /**
     * Get totals of income and expese from payments cash and card.
     *
     * @return
     */
    public function getTotalsAmountAttribute()
    {
        $transaction = collect($this->cashRegisterTransaction()->get()->toArray());
        $refund_amount = $transaction->where('type', 'credit_note_refund')->sum('amount');
        $open_amount = $transaction->where('type', 'open')->sum('amount');
        $cash_income_amount = $transaction->sum('cash_income_amount');
        $card_income_amount = $transaction->sum('card_income_amount');
        $cash_expense_amount = $transaction->sum('cash_expense_amount');
        $card_expense_amount = $transaction->sum('card_expense_amount');
        $discounts = $transaction->unique('document_id')->sum('discount');
        $gross_amount = ($cash_income_amount+$card_income_amount)-($cash_expense_amount+$card_expense_amount)+$discounts;
        $totalOrders = collect($transaction)->unique('document_id')->count();
        $totals_amount = [
            'cash_income_amount'  => $cash_income_amount,
            'card_income_amount'  => $card_income_amount,
            'cash_expense_amount' => $cash_expense_amount,
            'card_expense_amount' => $card_expense_amount,
            'refund_amount'       => $refund_amount,
            'cash_refund_amount'       => $refund_amount,
            'card_refund_amount'       => 0,
            'open_amount'       => $open_amount,
            'discounts'       => $discounts,
            'gross_amount'       => $gross_amount,
            'net_amount'       => $gross_amount-($refund_amount)-$discounts,
            'total_orders'       => $totalOrders,
        ];

        return $totals_amount;
    }

    public function getLineActionsAttribute(): array
    {
        $actions = [];

        return $actions;
    }

    public static function getCurrentOpenWareHouseId()
    {
        if (auth()->check()) {
            $currentShift = CashRegister::getCurrentShift();
            if (!empty($currentShift)) {
                return $currentShift->warehouse_id;
            }
        }

        return "";
    }

    public function getHours(){
        $start=$this->created_at;
        $end=$this->closed_at;
        $hours=$start->diff($end)->format('%H');
        return $hours;
    }
}
