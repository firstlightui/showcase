<?php

use App\Actions\TodayRunningLate;

return [
    'widgets' => [
        'clinic.today' => [
            'title' => 'Today',
            'description' => 'Your next appointment and the waiting room',
            'sizes' => ['small', 'medium', 'lock'],
        ],
    ],

    'actions' => [
        'clinic.running-late' => TodayRunningLate::class,
    ],

    'ios' => [
        'extension_suffix' => 'widgets',
        'app_group' => env('WIDGETS_IOS_APP_GROUP'),
        'provisioning_profile' => env('WIDGETS_IOS_PROVISIONING_PROFILE'),
    ],
];
