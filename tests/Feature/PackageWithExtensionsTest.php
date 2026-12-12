<?php

use App\Console\Commands\PackageWithExtensions;
use Illuminate\Support\Facades\Artisan;

it('packages through the extension-aware command', function () {
    expect(Artisan::all()['native:package'])->toBeInstanceOf(PackageWithExtensions::class);
});

it('adds each configured extension profile next to the app profile', function () {
    config([
        'nativephp.app_id' => 'dev.firstlightui.showcase',
        'live-activities.ios.provisioning_profile' => 'LA Profile',
        'quick-controls.ios.provisioning_profile' => null,
        'widgets.ios.provisioning_profile' => 'Widgets Profile',
    ]);
    $path = tempnam(sys_get_temp_dir(), 'export-');

    (new class extends PackageWithExtensions
    {
        public function write(string $path): void
        {
            $this->createPlistFile($path, ['provisioningProfiles' => ['dev.firstlightui.showcase' => 'App Profile']]);
        }
    })->write($path);

    $plist = file_get_contents($path);
    unlink($path);

    expect($plist)
        ->toContain('<key>dev.firstlightui.showcase</key>', '<string>App Profile</string>')
        ->toContain('<key>dev.firstlightui.showcase.liveactivities</key>', '<string>LA Profile</string>')
        ->toContain('<key>dev.firstlightui.showcase.widgets</key>', '<string>Widgets Profile</string>')
        ->not->toContain('quickcontrols');
});
