<?php

namespace Modules\Pos\BulkActions;

use App\Abstracts\BulkAction;
use Modules\Pos\Models\CashRegister as ModelsCashRegister;

class CashRegister extends BulkAction
{
    public $model = ModelsCashRegister::class;

    public $text = 'pos::general.cash-register';

    public $path = [
        'group' => 'cashRegister',
        'type' => 'cashRegister',
    ];

    public $actions = [];

}
