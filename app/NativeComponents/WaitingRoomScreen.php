<?php

namespace App\NativeComponents;

use App\Support\WaitingRoom;
use FirstlightUI\Facades\Feedback;
use FirstlightUI\LiveActivities\Facades\LiveActivities;
use FirstlightUI\NativeComponent;
use Illuminate\View\View;

/**
 * firstlightui/live-activities: a clinic waiting room on the Lock Screen and Dynamic Island on
 * iOS, and as a Live Update on Android.
 */
class WaitingRoomScreen extends NativeComponent
{
    public function checkIn(): void
    {
        $this->report(LiveActivities::start(WaitingRoom::KEY, WaitingRoom::content(ahead: 3, minutes: 15)) !== null, 'Checked in. Lock the phone to see it');
    }

    public function advance(): void
    {
        $this->report(LiveActivities::update(WaitingRoom::KEY, WaitingRoom::content(ahead: 1, minutes: 4)) !== null, 'One ahead of you now');
    }

    public function finish(): void
    {
        $this->report(LiveActivities::end(WaitingRoom::KEY), 'Visit finished');
    }

    private function report(bool $applied, string $message): void
    {
        $applied
            ? Feedback::success($message)->send()
            : Feedback::warning('Live Activities need a native build, and Live Activities or notifications turned on')->send();
    }

    /** Display rows redraw the screen when tapped, showing the latest state. */
    public function refresh(): void {}

    public function render(): View
    {
        $activity = LiveActivities::find(WaitingRoom::KEY);

        return view('native.waiting-room', [
            'showing' => $activity === null ? 'Not showing' : $activity->content['title'],
            'lateAt' => cache('waiting-room.late-at'),
        ]);
    }
}
