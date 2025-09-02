<?php

return [

    'defaults' => [
        'guard' => 'web',
        'passwords' => 'oftalmologos',
    ],

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'oftalmologos',
        ],

        'api' => [
            'driver' => 'token',
            'provider' => 'oftalmologos',
            'hash' => false,
        ],
    ],

    'providers' => [
        'oftalmologos' => [
            'driver' => 'eloquent',
            'model' => App\Models\Oftalmologo::class,
        ],
    ],

    'passwords' => [
        'oftalmologos' => [
            'provider' => 'oftalmologos',
            'table' => 'password_resets',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,

];
