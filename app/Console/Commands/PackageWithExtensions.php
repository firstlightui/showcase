<?php

namespace App\Console\Commands;

use Native\Mobile\Commands\PackageCommand;

/**
 * NativePHP's manual IPA export re-signs embedded extensions without their
 * entitlements or profiles, which strips the App Group the lock screen
 * extensions share with the app. With extension profiles configured, export
 * through Xcode instead and name a profile for every extension.
 */
class PackageWithExtensions extends PackageCommand
{
    protected function exportArchive(string $archivePath): ?string
    {
        if ($this->extensionProfiles() !== []) {
            return $this->exportArchiveWithXcode($archivePath);
        }

        return parent::exportArchive($archivePath);
    }

    protected function createPlistFile(string $path, array $data): void
    {
        if (isset($data['provisioningProfiles'])) {
            $data['provisioningProfiles'] += $this->extensionProfiles();
        }

        parent::createPlistFile($path, $data);
    }

    /** @return array<string, string> extension bundle id => profile name */
    protected function extensionProfiles(): array
    {
        $profiles = [];

        foreach (['live-activities', 'quick-controls', 'widgets'] as $plugin) {
            $profile = config("{$plugin}.ios.provisioning_profile");

            if (is_string($profile) && $profile !== '') {
                $profiles[config('nativephp.app_id').'.'.config("{$plugin}.ios.extension_suffix")] = $profile;
            }
        }

        return $profiles;
    }
}
