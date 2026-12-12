<?php

namespace App\Actions;

use FirstlightUI\Widgets\WidgetContent;
use FirstlightUI\Widgets\WidgetPress;
use Illuminate\Support\Facades\Log;

/** The Today widget's "Running late" button: notes when it was pressed and says so on the widget. */
final class TodayRunningLate
{
    public function __invoke(WidgetPress $press): WidgetContent
    {
        Log::info('Widgets: running late', ['queued' => $press->queued]);

        cache()->forever('clinic-today.late-at', $press->pressedAt->toIso8601String());

        return WidgetContent::fromArray($press->content)
            ->subtitle('Running 15 min late');
    }
}
