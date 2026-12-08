<?php

return [

    'defaults' => [
        'guard' => 'funcionario',
        'passwords' => 'funcionarios',
    ],

    'guards' => [
        'funcionario' => [
            'driver' => 'session',
            'provider' => 'funcionarios',
        ],

        'ciudadano' => [
            'driver' => 'session',
            'provider' => 'ciudadanos',
        ],
    ],

    'providers' => [
        'funcionarios' => [
            'driver' => 'eloquent',
            'model' => App\Models\Funcionario::class,
        ],

        'ciudadanos' => [
            'driver' => 'eloquent',
            'model' => App\Models\Ciudadano::class,
        ],
    ],

    'passwords' => [
        'funcionarios' => [
            'provider' => 'funcionarios',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],

        'ciudadanos' => [
            'provider' => 'ciudadanos',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,

];
