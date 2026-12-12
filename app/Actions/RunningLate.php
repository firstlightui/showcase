<?php

namespace App\Actions;

use App\Support\WaitingRoom;
use FirstlightUI\LiveActivities\ActionInvocation;
use FirstlightUI\LiveActivities\Content;
use Illuminate\Support\Facades\Log;

/**
 * The waiting room's "Running late" button. It runs in the app's PHP, which the system starts in
 * the background when the button is pressed with the app closed. A real app would tell the clinic's
 * server here; Showcase logs it and gives the patient 10 more minutes.
 */
final class RunningLate
{
    public function __invoke(ActionInvocation $invocation): Content
    {
        Log::info('Waiting room: running late', [
            'activity' => $invocation->key,
            'pressed_at' => $invocation->pressedAt->toIso8601String(),
            'queued' => $invocation->queued,
        ]);

        cache()->forever('waiting-room.late-at', $invocation->pressedAt->toIso8601String());

        return WaitingRoom::content(ahead: 2, minutes: 19, late: true);
    }
}
