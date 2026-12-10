<?php

namespace App\Models\Document;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Abstracts\Model;

class DocumentOptions extends Model
{
    use HasFactory;

    protected $fillable = ['document_id', 'key', 'value'];

    public function document()
    {
        return $this->belongsTo(Document::class);
    }
}
