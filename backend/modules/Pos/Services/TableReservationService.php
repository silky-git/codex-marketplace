<?php

namespace Modules\Pos\Services;

use DateTime;
use DateInterval;
use Modules\Pos\Models\RestaurantOperatingHour;
use Modules\Pos\Models\RestaurantTableReservation;

class TableReservationService
{
    public function getAvailableTimeSlots(DateTime $date, $tableId)
    {
        // Step 1: Get the day of the week from the provided date
        $dayOfWeek = $date->format('l'); // Get full textual representation of the day of the week

        // Step 2: Retrieve Operating Hours for the given day
        $hours = RestaurantOperatingHour::where('day', $dayOfWeek)->first();
        if (!$hours) {
            return []; // If no operating hours are found for the day, return an empty array
        }

        // Step 3: Initialize start and end times for the operating hours on the specified date
        $startTime = new DateTime($date->format('Y-m-d') . ' ' . $hours->start_time);
        $endTime = new DateTime($date->format('Y-m-d') . ' ' . $hours->end_time);

        // If end time is earlier than start time, it means the operating hours span across two days
        if ($endTime <= $startTime) {
            $endTime->modify('+1 day');
        }

        $oneHourInterval = new DateInterval('PT1H'); // Create a DateInterval object for 1 hour

        $availableSlots = [];
        // Step 4: Loop through the operating hours to find available slots every hour
        while ($startTime < $endTime) {
            $slotEndTime = clone $startTime;
            $slotEndTime->add($oneHourInterval); // Calculate the end time of the current slot

            // If the slot end time exceeds the operating end time, break the loop
            if ($slotEndTime > $endTime) {
                break;
            }

            // Step 5: Check if there are any existing reservations for the table during this time slot on the specified date
            $hasReservation = RestaurantTableReservation::where('table_id', $tableId)
                ->where(function ($query) use ($startTime, $slotEndTime) {
                    $query->where('start_time', '<', $slotEndTime->format('Y-m-d H:i:s'))
                        ->where('end_time', '>', $startTime->format('Y-m-d H:i:s'));
                })
                ->exists();

            // Step 6: If no reservations exist, add the slot to the available slots array
            if (!$hasReservation) {
                $availableSlots[] = [
                    'start_time' => $startTime->format('Y-m-d H:i'),
                ];
            }

            // Step 7: Move to the next hour slot
            $startTime->add($oneHourInterval);
        }

        // Step 8: Return the array of available slots
        return $availableSlots;
    }
}
