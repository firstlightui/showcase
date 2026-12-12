<?php

use App\Actions\StartVisit;
use App\Actions\ToggleClinic;

return [
    'controls' => [
        'clinic.open' => [
            'type' => 'toggle',
            'title' => 'Clinic open',
            'action' => ToggleClinic::class,
            'icon' => 'door.left.hand.open',
            'android_icon' => 'power',
            'unlock' => true,
        ],
        'visits.start' => [
            'type' => 'button',
            'title' => 'Start visit',
            'action' => StartVisit::class,
            'icon' => 'stethoscope',
            'android_icon' => 'play',
        ],
        // Opens the Today screen without running PHP first.
        'schedule.today' => [
            'type' => 'button',
            'title' => 'Today',
            'open' => '/today',
            'icon' => 'calendar',
            'android_icon' => 'schedule',
        ],
    ],

    'ios' => [
        'extension_suffix' => 'quickcontrols',
        'app_group' => env('QUICK_CONTROLS_IOS_APP_GROUP'),
        'provisioning_profile' => env('QUICK_CONTROLS_IOS_PROVISIONING_PROFILE'),
    ],
];
