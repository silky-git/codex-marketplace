<?php

namespace Modules\Expenses\Models;

use App\Abstracts\Model;
use App\Models\Document\DocumentItem;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentItemAddition extends Model
{
    protected $table = 'expenses_document_item_additions';

    protected $fillable = [
        'company_id',
        'document_item_id',
        'expense_date',
    ];
}
