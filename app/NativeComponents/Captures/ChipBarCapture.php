<?php

namespace App\NativeComponents\Captures;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

class ChipBarCapture extends NativeComponent
{
    public ?string $serviceDate = '2026-12-15';

    public ?string $provider = 'shah';

    public ?string $feeSchedule = 'mbs';

    public ?string $referral = 'r3102';

    public function navTitle(): string
    {
        return 'Firstlight Chip Bar';
    }

    public function render(): View
    {
        return view('native.captures.chip-bar');
    }
}
