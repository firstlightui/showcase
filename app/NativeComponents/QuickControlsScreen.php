<?php

namespace App\NativeComponents;

use FirstlightUI\Facades\Feedback;
use FirstlightUI\NativeComponent;
use FirstlightUI\QuickControls\ControlState;
use FirstlightUI\QuickControls\Facades\QuickControls;
use Illuminate\View\View;

/**
 * firstlightui/quick-controls: a clinic's controls in Control Center on iOS and Quick Settings on
 * Android, defined in config/quick-controls.php.
 */
class QuickControlsScreen extends NativeComponent
{
    public function openClinic(): void
    {
        $this->set(true);
    }

    public function closeClinic(): void
    {
        $this->set(false);
    }

    private function set(bool $open): void
    {
        cache()->forever('quick-controls.clinic-open', $open);

        QuickControls::set('clinic.open', new ControlState($open, $open ? 'Taking patients' : 'Closed'))
            ? Feedback::success($open ? 'Clinic open' : 'Clinic closed')->send()
            : Feedback::warning('Quick controls need a native build')->send();
    }

    /** Display rows redraw the screen when tapped, showing the latest state. */
    public function refresh(): void {}

    public function render(): View
    {
        $open = QuickControls::state('clinic.open')?->on ?? cache('quick-controls.clinic-open', false);

        return view('native.quick-controls', [
            'clinic' => $open ? 'Open' : 'Closed',
            'visitStartedAt' => cache('quick-controls.visit-started-at'),
        ]);
    }
}
