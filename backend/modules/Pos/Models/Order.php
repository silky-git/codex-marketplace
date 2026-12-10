<?php

namespace Modules\Pos\Models;

use App\Models\Document\Document;
use App\Models\Plugins\ItbaVehicle;
use App\Models\Plugins\ItbaVisitor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\Factory;
use Laratrust\Contracts\Ownable;

class Order extends Document implements Ownable
{
    public const TYPE = 'pos-order';
    protected $appends = ['discount_amount', 'due_amount', 'payment_methods'];


    protected static function booted()
    {
        static::addGlobalScope(self::TYPE, function (Builder $builder) {
            $builder->where('type', self::TYPE);
        });
    }

    public function getTemplatePathAttribute($value = null)
    {
        return $value ?: 'pos::orders.print_default';
    }

    public function getLineActionsAttribute(): array
    {
        $actions = [];

        $alias = config('type.document.' . $this->type . '.alias');
        $group = config('type.document.' . $this->type . '.group');
        $prefix = config('type.document.' . $this->type . '.route.prefix');
        $permission_prefix = config('type.document.' . $this->type . '.permission.prefix');
        $translation_prefix = config('type.document.' . $this->type . '.translation.prefix');

        try {
            $actions[] = [
                'title'      => trans('general.show'),
                'icon'       => 'visibility',
                'url'        => route($alias . '.' . $prefix . '.show', $this->id),
                'permission' => 'read-' . $group . '-' . $permission_prefix,
            ];
        } catch (\Exception $e) {
        }

        //TODO: uncomment this after implementing the order updating
        //        try {
        //            if (!$this->reconciled) {
        //                $actions[] = [
        //                    'title'      => trans('general.edit'),
        //                    'icon'       => 'edit',
        //                    'url'        => route($alias . '.' . $prefix . '.edit', $this->id),
        //                    'permission' => 'update-' . $group . '-' . $permission_prefix,
        //                ];
        //            }
        //        } catch (\Exception $e) {
        //        }

        try {
            $actions[] = [
                'title'      => trans('general.duplicate'),
                'icon'       => 'file_copy',
                'url'        => route($alias . '.' . $prefix . '.duplicate', $this->id),
                'permission' => 'create-' . $group . '-' . $permission_prefix,
            ];
        } catch (\Exception $e) {
        }

        try {
            $actions[] = [
                'title'      => trans('general.print'),
                'icon'       => 'print',
                'url'        => route($alias . '.' . $prefix . '.print', $this->id),
                'permission' => 'read-' . $group . '-' . $permission_prefix,
                'attributes' => [
                    'target' => '_blank',
                ],
            ];
        } catch (\Exception $e) {
        }

        try {
            $actions[] = [
                'title'      => trans('general.download_pdf'),
                'icon'       => 'pdf',
                'url'        => route($alias . '.' . $prefix . '.pdf', $this->id),
                'permission' => 'read-' . $group . '-' . $permission_prefix,
                'attributes' => [
                    'target' => '_blank',
                ],
            ];
        } catch (\Exception $e) {
        }

        $actions[] = [
            'type' => 'divider',
        ];

        try {
            $actions[] = [
                'type'       => 'button',
                'title'      => trans('general.share_link'),
                'icon'       => 'share',
                'url'        => route($alias . '.' . 'modals.' . $prefix . '.share.create', $this->id),
                'permission' => 'read-' . $group . '-' . $permission_prefix,
                'attributes' => [
                    '@click' => 'onShareLink("' . route($alias . '.' . 'modals.' . $prefix . '.share.create', $this->id) . '")',
                ],
            ];
        } catch (\Exception $e) {
        }

        $actions[] = [
            'type' => 'divider',
        ];

        // try {
        //     $actions[] = [
        //         'title'      => trans('general.cancel'),
        //         'icon'       => 'cancel',
        //         'url'        => route($alias . '.' . $prefix . '.cancelled', $this->id),
        //         'permission' => 'update-' . $group . '-' . $permission_prefix,
        //     ];
        // } catch (\Exception $e) {
        // }

        $actions[] = [
            'type' => 'divider',
        ];

        try {
            // $actions[] = [
            //     'type'       => 'delete',
            //     'icon'       => 'delete',
            //     'title'      => $translation_prefix,
            //     'route'      => $alias . '.' . $prefix . '.destroy',
            //     'permission' => 'delete-' . $group . '-' . $permission_prefix,
            //     'model'      => $this,
            // ];
        } catch (\Exception $e) {
        }

        return $actions;
    }

    protected static function newFactory(): Factory
    {
        return \Modules\Pos\Database\Factories\Order::new();
    }

    public function totals()
    {
        return $this->hasMany('App\Models\Document\DocumentTotal', 'document_id');
    }

    /**
     * Get the discount percentage.
     *
     * @return string
     */
    public function getDiscountAmountAttribute()
    {
        $discount = $this->totals->where('code', 'discount')->makeHidden('title')->pluck('amount')->first() ?? 0;

        return $discount;
    }

    /**
     * Get the paid amount.
     *
     * @return number
     */
    public function getPaidAttribute()
    {
        if (empty($this->amount)) {
            return false;
        }

        $paid = 0;

        $code = $this->currency_code;
        $rate = $this->currency_rate;
        $precision = config('money.' . $code . '.precision');

        if ($this->transactions->count()) {
            foreach ($this->transactions as $transaction) {
                if ($transaction->type != 'income') {
                    continue;
                }
                $amount = $transaction->amount;

                if ($code != $transaction->currency_code) {
                    $amount = $this->convertBetween($amount, $transaction->currency_code, $transaction->currency_rate, $code, $rate);
                }

                $paid += $amount;
            }
        }

        return round($paid, $precision);
    }

    /**
     * Get the un paid amount.
     *
     * @return number
     */
    public function getDueAmountAttribute()
    {
        if (empty($this->amount)) {
            return false;
        }

        $dueAmount = 0;
        $code = $this->currency_code;
        $precision = config('money.' . $code . '.precision');

        if ($this->transactions->count()) {
            $dueAmount = $this->amount - $this->paid;
        }

        return round($dueAmount, $precision);
    }

    /**
     * Get array of payments method.
     *
     * @return array
     */
    public function getPaymentMethodsAttribute()
    {
        $payments = $this->transactions()->get()->map(function ($payment) {
            return  $payment->payment_method  == "offline-payments.bank_card.pos" ? trans("pos::pos.card") : trans("pos::pos.cash");
        })->toArray();
        return $payments;
    }

    public function scopeWithCreditNotes(Builder $query): Builder
    {
        return $query->withoutGlobalScope(self::TYPE)
            ->where(function ($q) {
                $q->where('type', self::TYPE)
                    ->orWhere(function ($q) {
                        $q->where('type', 'credit-note')
                            ->whereNotNull('order_number');
                    });
            });
    }

}
