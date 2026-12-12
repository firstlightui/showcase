<?php

namespace App\Actions;

use FirstlightUI\QuickControls\ControlPress;
use FirstlightUI\QuickControls\ControlState;
use Illuminate\Support\Facades\Log;

/**
 * The "Clinic open" control in Control Center and Quick Settings. It runs in the app's PHP, which
 * the system starts in the background when the control is pressed with the app closed. A real app
 * would tell the clinic's server here; Showcase logs it and remembers the answer.
 */
final class ToggleClinic
{
    public function __invoke(ControlPress $press): ControlState
    {
        Log::info('Quick controls: clinic '.($press->on ? 'opened' : 'closed'), ['queued' => $press->queued]);

        cache()->forever('quick-controls.clinic-open', (bool) $press->on);

        return new ControlState((bool) $press->on, $press->on ? 'Taking patients' : 'Closed');
    }
}
