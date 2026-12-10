<?php

namespace Modules\Salesperson\Models;

use App\Abstracts\Model;

class Salesperson extends Model
{
    protected $table = 'salesperson_documents';

    protected $fillable = [
        'company_id',
        'document_id',
        'employee_id',
        'position_id'
    ];

    public function document()
    {
        return $this->belongsTo('App\Models\Document\Document');
    }

    public function employee()
    {
        return $this->belongsTo('Modules\Employees\Models\Employee');
    }
}
