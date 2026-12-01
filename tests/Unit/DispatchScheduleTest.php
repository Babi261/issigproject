<?php

namespace Tests\Unit;

use App\Services\DispatchSchedule;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class DispatchScheduleTest extends TestCase
{
    public function test_daily_departure_keeps_the_deposit_date(): void
    {
        $schedule = new DispatchSchedule;

        $this->assertSame(
            '2026-12-01',
            $schedule->departureDate('2026-12-01', 0)->toDateString()
        );
    }

    public function test_weekly_departure_uses_the_next_matching_weekday(): void
    {
        $schedule = new DispatchSchedule;

        $this->assertSame(
            '2026-12-07',
            $schedule->departureDate('2026-12-01', 1)->toDateString()
        );
        $this->assertSame(
            '2026-12-07',
            $schedule->departureDate('2026-12-07', 1)->toDateString()
        );
    }

    public function test_sunday_delivery_moves_to_monday(): void
    {
        $schedule = new DispatchSchedule;
        $departureDate = $schedule->departureDate('2026-11-30', 0);

        $this->assertSame(
            '2026-12-07',
            $schedule->deliveryDate($departureDate, 6)->toDateString()
        );
    }

    public function test_invalid_frequency_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new DispatchSchedule)->departureDate('2026-12-01', 6);
    }

    public function test_negative_travel_time_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new DispatchSchedule)->deliveryDate(
            (new DispatchSchedule)->departureDate('2026-12-01', 0),
            -1
        );
    }
}
