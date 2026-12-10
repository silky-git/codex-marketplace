<?php

namespace Modules\Warehouse\Models;

use App\Abstracts\Model;
use App\Models\Auth\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class DocumentFulfillmentComment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'document_fulfillment_id',
        'comment',
        'commented_by',
    ];

    /**
     * Get the user that owns the DocumentFulfillmentComment
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'commented_by', 'id');
    }

    ## QUERY SCOPES
    /**
     * Scope a query to comment author/user.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeWithUser($query): \Illuminate\Database\Eloquent\Builder
    {
        return $query->with('user', function ($q) {
            $q->select('id', 'name', 'email');
        });
    }

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        // return \Modules\Warehouse\Database\Factories\DocumentFulfillmentComment::new();
    }
}
