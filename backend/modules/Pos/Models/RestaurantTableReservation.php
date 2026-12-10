<?php

namespace Modules\Pos\Models;

use App\Abstracts\Model;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Pos\Enums\ReservationStatusEnum;

class RestaurantTableReservation extends Model
{
    protected $fillable = ['company_id', 'table_id', 'start_time', 'end_time', 'customer_name', 'customer_phone', 'status', 'estimated_waiting_time'];


    protected $casts = [
        'status' => ReservationStatusEnum::class,
    ];

    public function table()
    {
        return $this->belongsTo(RestaurantTable::class, 'table_id');
    }

    public function scopeFilterByTable($query, $tableId)
    {
        return $tableId ? $query->where('table_id', $tableId) : $query;
    }

    public function scopeFilterByUpcomingReservations($query, $upcoming)
    {
        return $upcoming ? $query->whereDate('start_time', '>=', Carbon::now()->format('Y-m-d')) : $query;
    }

    public function scopeFilterByStartDate($query, $startDate)
    {
        return $startDate ? $query->whereDate('start_time', $startDate) : $query;
    }

    public function scopeFilterByStartTime($query, $startTime)
    {
        return $startTime ? $query->whereTime('start_time', $startTime) : $query;
    }

    public function scopeFilterByStatus($query, $status)
    {
        return $status ? $query->where('status', $status) : $query;
    }

    public function scopeFilterByNoOfChairs($query, $noOfChairsFrom, $noOfChairsTo)
    {
        return ($noOfChairsFrom && $noOfChairsTo)
            ? $query->whereHas('table', function ($q) use ($noOfChairsFrom, $noOfChairsTo) {
                $q->whereBetween('no_of_chair', [$noOfChairsFrom, $noOfChairsTo]);
            })
            : $query;
    }

    public function scopeSearchByKeyword($query, $keyword)
    {
        if ($keyword) {
            $fillable = $this->getFillable();
            $query->where(function ($q) use ($fillable, $keyword) {
                foreach ($fillable as $attribute) {
                    $q->orWhere($attribute, 'like', '%' . $keyword . '%');
                }
            });
        }

        return $query;
    }

    public function scopeSortByColumn($query, $sortBy, $sortType)
    {
        $fillable = $this->getFillable();
        if ($sortBy && $sortType && in_array($sortBy, $fillable)) {
            return $query->orderBy($sortBy, $sortType);
        }

        return $query;
    }
}
