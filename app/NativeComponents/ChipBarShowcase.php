<?php

namespace App\NativeComponents;

use Illuminate\View\View;

class ChipBarShowcase extends ShowcaseScreen
{
    public ?string $serviceDate = '2026-12-15';

    public ?string $provider = 'shah';

    public ?string $feeSchedule = 'mbs';

    public ?string $referral = 'r3102';

    /** A fresh token each time asks the bar to peek again. */
    public int $opening = 1;

    /** @var array<string, string> */
    public array $providers = [
        'shah' => 'Dr Priya Shah (2345673B)',
        'pham' => 'Dr Anh Pham (2087411K)',
    ];

    /** @var array<string, string> */
    public array $feeSchedules = [
        'mbs' => 'MBS 2026',
        'ama' => 'AMA List',
        'gap' => 'Known gap',
    ];

    /** @var array<string, string> */
    public array $referrals = [
        'r3102' => '#3102 Dr Anh Pham',
        'none' => 'No referral',
    ];

    public function reopen(): void
    {
        $this->opening++;
    }

    public function navTitle(): string
    {
        return 'Firstlight Chip Bar';
    }

    public function render(): View
    {
        return view('native.chip-bar-showcase');
    }
}
