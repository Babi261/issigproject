<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use InvalidArgumentException;

class DispatchSchedule
{
    public function departureDate(string $depositDate, int $frequency): CarbonImmutable
    {
        $date = CarbonImmutable::parse($depositDate)->startOfDay();

        if ($frequency === 0) {
            return $date;
        }

        if ($frequency < 1 || $frequency > 5) {
            throw new InvalidArgumentException('Departure frequency must be between 0 and 5.');
        }

        $daysUntilDeparture = ($frequency - $date->dayOfWeekIso + 7) % 7;

        return $date->addDays($daysUntilDeparture);
    }

    public function deliveryDate(CarbonImmutable $departureDate, int $travelDays): CarbonImmutable
    {
        if ($travelDays < 0) {
            throw new InvalidArgumentException('Travel days cannot be negative.');
        }

        $deliveryDate = $departureDate->addDays($travelDays);

        return $deliveryDate->isSunday() ? $deliveryDate->addDay() : $deliveryDate;
    }
}
