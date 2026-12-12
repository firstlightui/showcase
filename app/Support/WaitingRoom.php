<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use FirstlightUI\LiveActivities\Content;

/**
 * The waiting-room Live Activity: the patient's place in the queue and a countdown to their turn.
 * The doctor's name is private, so a locked phone shows "Appointment today" instead.
 */
final class WaitingRoom
{
    public const string KEY = 'visit-812';

    public const string VISIT_PATH = '/visit';

    public static function content(int $ahead, int $minutes, bool $late = false): Content
    {
        return Content::make($ahead === 0 ? "You're next" : "{$ahead} ahead of you")
            ->subtitle($late ? 'Dr Lee · told the clinic you’re running late' : 'Dr Lee · Room 4')
            ->private('Appointment today', 'Open to see details')
            ->countdown(CarbonImmutable::now()->addMinutes($minutes))
            ->progress((3 - $ahead) / 3)
            ->icon('clock.fill')
            ->color('#0A84FF')
            ->link(self::VISIT_PATH)
            ->button('visits.late', $late ? 'Late noted' : 'Running late');
    }
}
