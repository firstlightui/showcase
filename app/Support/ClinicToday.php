<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use FirstlightUI\Widgets\WidgetContent;

/**
 * The clinic's Today widget: the next appointment, a countdown to it and the waiting room. The
 * patients' names are private, so a locked iPhone shows "Appointment today" instead.
 */
final class ClinicToday
{
    public const string WIDGET = 'clinic.today';

    public const string PATH = '/today';

    public static function content(int $minutes = 25, bool $late = false): WidgetContent
    {
        return WidgetContent::make('Today')
            ->value('10:30 · Ana Ruiz')
            ->subtitle($late ? 'Running 15 min late' : '2 waiting · Dr Lee')
            ->row('Ana Ruiz', '10:30')
            ->row('Ben Cho', '11:00')
            ->row('Cleo Park', '11:30')
            ->private('Appointment today', 'Unlock to see who')
            ->countdown(CarbonImmutable::now()->addMinutes($minutes))
            ->progress(1 / 3)
            ->icon('calendar')
            ->color('#0A84FF')
            ->link(self::PATH)
            ->button('clinic.running-late', $late ? 'Late noted' : 'Running late');
    }
}
