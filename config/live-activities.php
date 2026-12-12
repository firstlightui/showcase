<?php

use App\Actions\RunningLate;

return [
    'actions' => [
        'visits.late' => RunningLate::class,
    ],

    'push' => env('LIVE_ACTIVITIES_PUSH', false),

    'aps_environment' => env('LIVE_ACTIVITIES_APS_ENVIRONMENT', 'development'),

    'ios' => [
        'extension_suffix' => 'liveactivities',
        'provisioning_profile' => env('LIVE_ACTIVITIES_IOS_PROVISIONING_PROFILE'),
    ],
];
