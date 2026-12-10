<?php

namespace Modules\DoubleEntry\Models;

use App\Abstracts\Model;

class AccountContact extends Model
{
    protected $table = 'double_entry_account_contact';

    protected $fillable = ['company_id', 'account_id', 'contact_id', 'type'];

    public function account()
    {
        return $this->belongsTo('Modules\DoubleEntry\Models\Account', 'account_id', 'id');
    }

    public function contact()
    {
        return $this->belongsTo('App\Models\Common\Contact', 'contact_id', 'id');
    }
}
