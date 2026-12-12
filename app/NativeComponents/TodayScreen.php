<?php

namespace App\NativeComponents;

use App\Support\ClinicToday;
use FirstlightUI\Facades\Feedback;
use FirstlightUI\NativeComponent;
use FirstlightUI\Widgets\Facades\Widgets;
use Illuminate\View\View;

/**
 * firstlightui/widgets: a clinic's Today widget on the Home Screen and the iOS Lock Screen, and
 * on the Android home screen. Tapping the widget opens this screen.
 */
class TodayScreen extends NativeComponent
{
    public function fill(): void
    {
        $this->report(Widgets::set(ClinicToday::WIDGET, ClinicToday::content()), 'Widget updated');
    }

    public function soon(): void
    {
        $this->report(Widgets::set(ClinicToday::WIDGET, ClinicToday::content(minutes: 2)), 'Next appointment in 2 minutes');
    }

    private function report(bool $applied, string $message): void
    {
        $applied
            ? Feedback::success($message)->send()
            : Feedback::warning('Widgets need a native build')->send();
    }

    /** Display rows redraw the screen when tapped, showing the latest state. */
    public function refresh(): void {}

    public function render(): View
    {
        $content = Widgets::content(ClinicToday::WIDGET)?->toArray();

        return view('native.today', [
            'showing' => $content === null ? 'Nothing yet' : ($content['subtitle'] ?? $content['title']),
            'lateAt' => cache('clinic-today.late-at'),
        ]);
    }
}
