<?php

namespace App\Models\Document;

use App\Models\Document\Document;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DocumentTax extends Model
{
    protected $table = 'document_tax'; // Specify the table name if it's different from the model name in plural form

    protected $fillable = [
        'type',
        'document_id',
        'tax_id',
        'name',
        'amount',
        'company_id',
    ];

    public function document()
    {
        return $this->belongsTo(Document::class, 'document_id');
    }
}
