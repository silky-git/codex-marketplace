<?php

namespace Modules\Assets\Models;

use App\Abstracts\Model;
use Bkwld\Cloner\Cloneable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Assets\Database\Factories\Allotment as AllotmentFactory;
use Modules\Employees\Models\Employee;

class Allotment extends Model
{
    use HasFactory;

    use Cloneable;

    protected $table = 'assets_allotments';

    protected $fillable = [
        'company_id',
        'asset_id',
        'employee_id',
        'employee_name',
        'given_date',
        'return_date',
    ];

    protected $casts = [
        'given_date'  => 'date',
        'return_date' => 'date',
    ];

    protected $searchStringColumns = [
        'employee_id' => ['searchable' => true],
    ];

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    protected static function newFactory(): AllotmentFactory
    {
        return AllotmentFactory::new();
    }

    /**
     * Get the line actions.
     *
     * @return array
     */
    public function getLineActionsAttribute()
    {
        return [
            [
                'type' => 'button',
                'title' => trans('general.edit'),
                'icon' => 'edit',
                'attributes' => [
                    'data-action' => 'edit_allotment',
                    'data-edit-route'=> route('assets.modals.allotments.edit', $this->id),
                ],
                'permission' => 'update-assets-allotments',
            ],
            [
                'type' => 'button',
                'title' => trans('assets::allotments.send_mail'),
                'icon' => 'email',
                'attributes' => [
                    'disabled' => ! $this->employee->contact || empty($this->employee->email),
                    'data-action'=>'prepare_allotment_notice',
                    'data-prepare-notice-route' => route('assets.modals.allotments.prepare-notice', $this->id)
                ],
                'permission' => 'create-employees-employees',
            ],
            [
                'type' => 'delete',
                'title' => trans_choice('assets::general.allotments', 1),
                'model-name' => 'employee_name',
                'route' => 'assets.modals.allotments.destroy',
                'permission' => 'delete-assets-allotments',
                'model' => $this,
            ],
            [
                'title' => trans('general.print'),
                'url' => route('assets.allotments.print', $this->id),
                'permission' => 'read-employees-employees',
            ],
            [
                'title' => trans('general.download_pdf'),
                'url' => route('assets.allotments.pdf', $this->id),
                'permission' => 'read-employees-employees',
            ],
        ];
    }
}
