<?php

namespace App\Actions;

use FirstlightUI\QuickControls\ControlPress;
use FirstlightUI\QuickControls\ControlState;
use Illuminate\Support\Facades\Log;

/** The "Start visit" control: a button that records when it was last pressed. */
final class StartVisit
{
    public function __invoke(ControlPress $press): ControlState
    {
        Log::info('Quick controls: visit started', ['queued' => $press->queued]);

        cache()->forever('quick-controls.visit-started-at', $press->pressedAt->toIso8601String());

        return new ControlState(status: 'Started '.$press->pressedAt->format('H:i'));
    }
}
