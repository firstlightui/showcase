<?php

namespace App\NativeComponents;

use FirstlightUI\NativeComponent;
use Illuminate\View\View;

/** The screen a waiting-room Live Activity opens when tapped. */
class VisitScreen extends NativeComponent
{
    /** Display rows redraw the screen when tapped, showing the latest state. */
    public function refresh(): void {}

    public function render(): View
    {
        return view('native.visit');
    }
}
