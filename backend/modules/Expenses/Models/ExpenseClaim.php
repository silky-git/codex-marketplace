<?php

namespace Modules\Expenses\Models;

use App\Models\Document\Document;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Laratrust\Contracts\Ownable;
use Modules\Employees\Models\Employee;
use Modules\Expenses\Database\Factories\ExpenseClaim as ExpenseClaimFactory;

class ExpenseClaim extends Document implements Ownable
{
    public const TYPE = 'expense-claim';

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);

        $this->addCloneableRelation('details');
        $this->append('approved_at');
    }

    protected static function booted()
    {
        static::addGlobalScope(self::TYPE, function (Builder $builder) {
            $builder->where('type', self::TYPE);
        });
    }

    public function scopeAccrued(Builder $query): Builder
    {
        return $query->whereNotIn('status', ['draft', 'pending', 'cancelled']);
    }

    public function items(): HasMany
    {
        return parent::items()->with('expense_claim_addition');
    }

    public function details(): HasOne
    {
        return $this->hasOne(ExpenseClaimDetails::class, 'document_id');
    }

    public function employee(): ?Employee
    {
        return Employee::find($this->employee_id);
    }

    public function getTemplatePathAttribute($value = null)
    {
        return $value ?: 'expenses::expense_claims.print_default';
    }

    public function getEmployeeIdAttribute(): ?int
    {
        return $this->details ? $this->details->employee_id : null;
    }

    public function getApproverIdAttribute(): ?int
    {
        return $this->details ? $this->details->approver_id : null;
    }

    public function getReimburseAttribute(): bool
    {
        return $this->details ? $this->details->reimburse : false;
    }

    public function getReasonAttribute(): string
    {
        return $this->details ? ($this->details->reason ?? '') : '';
    }

    public function getApprovedAtAttribute(): ?string
    {
        $approved = $this->histories()->where('status', 'approved')->first();

        return $approved->created_at ?? null;
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending' => 'status-danger',
            'refused' => 'status-danger',
            'approved' => 'status-success',
            default => parent::getStatusLabelAttribute(),
        };
    }

    /**
     * Get the line actions.
     *
     * @return array
     */
    public function getLineActionsAttribute()
    {
        $actions = [];

        $group = config('type.document.' . $this->type . '.group');
        $prefix = config('type.document.' . $this->type . '.route.prefix');
        $permission_prefix = config('type.document.' . $this->type . '.permission.prefix');
        $translation_prefix = config('type.document.' . $this->type . '.translation.prefix');

        try {
            $actions[] = [
                'title' => trans('general.show'),
                'icon' => 'visibility',
                'url' => route($group . '.' . $prefix . '.show', $this->id),
                'permission' => 'read-' . $group . '-' . $permission_prefix,
            ];
        } catch (\Exception $e) {}

        try {
            if (! $this->reconciled) {
                $actions[] = [
                    'title' => trans('general.edit'),
                    'icon' => 'edit',
                    'url' => route($group . '.' . $prefix . '.edit', $this->id),
                    'permission' => 'update-' . $group . '-' . $permission_prefix,
                ];
            }
        } catch (\Exception $e) {}

        try {
            $actions[] = [
                'title' => trans('general.duplicate'),
                'icon' => 'file_copy',
                'url' => route($group . '.' . $prefix . '.duplicate', $this->id),
                'permission' => 'create-' . $group . '-' . $permission_prefix,
            ];
        } catch (\Exception $e) {}

        try {
            $actions[] = [
                'title' => trans('general.print'),
                'icon' => 'print',
                'url' => route($group . '.' . $prefix . '.print', $this->id),
                'permission' => 'read-' . $group . '-' . $permission_prefix,
                'attributes' => [
                    'target' => '_blank',
                ],
            ];
        } catch (\Exception $e) {}

        try {
            $actions[] = [
                'title' => trans('general.download_pdf'),
                'icon' => 'pdf',
                'url' => route($group . '.' . $prefix . '.pdf', $this->id),
                'permission' => 'read-' . $group . '-' . $permission_prefix,
                'attributes' => [
                    'target' => '_blank',
                ],
            ];
        } catch (\Exception $e) {}

        $actions[] = [
            'type' => 'divider',
        ];

        try {
            $actions[] = [
                'title' => trans('general.cancel'),
                'icon' => 'cancel',
                'url' => route($group . '.' . $prefix . '.cancelled', $this->id),
                'permission' => 'update-' . $group . '-' . $permission_prefix,
            ];
        } catch (\Exception $e) {}

        $actions[] = [
            'type' => 'divider',
        ];

        try {
            $actions[] = [
                'type' => 'delete',
                'icon' => 'delete',
                'title' => $translation_prefix,
                'route' => $group . '.' . $prefix . '.destroy',
                'permission' => 'delete-' . $group . '-' . $permission_prefix,
                'model' => $this,
            ];
        } catch (\Exception $e) {}

        return $actions;
    }

    protected static function newFactory(): Factory
    {
        return ExpenseClaimFactory::new();
    }
}
