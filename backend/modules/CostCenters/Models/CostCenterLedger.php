<?php

namespace Modules\CostCenters\Models;

use App\Abstracts\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CostCenterLedger extends Model
{
    use HasFactory;

    protected $table = 'cost_center_ledger';


    protected $appends = [
        'description',
        'journal_link',
        'account_code',
        'account_name',
        'name_with_code'
    ];

    protected $fillable = [
        "company_id",
        "account_id",
        "cost_center_id",
        "ledgerable_type",
        "ledger_id",
        "issued_at",
        "entry_type",
        "precentage",
        "credit",
        "debit",
        "reference",
        "notes",
        "journal_link"
    ];

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return \Modules\CostCenters\Database\Factories\CostCenterLEdger::new();
    }


    public function account()
    {
        return $this->belongsTo('Modules\DoubleEntry\Models\Account')->withDefault(['name' => trans('general.na')]);
    }


    public function cost_center()
    {
        return $this->belongsTo('Modules\CostCenters\Models\CostCenter');
    }

    public function transaction()
    {
        return $this->belongsTo('App\Models\Banking\Transaction', 'ledgerable_id', 'id');
    }

    public function getDescriptionAttribute()
    {

        switch ($this->entry_type) {
            case 'income':
            case 'expense':
                return Str::upper(trans("cost-centers::general.".$this->transaction->type."")) . "  " . $this->transaction->number;
                break;
            default:
                return "-------";
                break;
        }
    }

    public function getJournalLinkAttribute()
    {
        switch ($this->entry_type) {
            case 'income':
            case 'expense':
                return '<a href="' . route('transactions.show', $this->transaction->id) . '" target="_blank">' . $this->transaction->number . '</a>';
                break;
            default:
                return "-------";
                break;
        }
    }

    public function getAccountCodeAttribute()
    {
        return $this->account->code;
    }

    public function getAccountNameAttribute()
    {
        return trans($this->account->name);
    }


    public function getNameWithCodeAttribute()
    {
        return $this->cost_center->code . " ----- " . $this->cost_center->name;
    }
}
